<?php
namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * One-click payment: marks the payment Paid and confirms the booking.
     * Runs in a transaction with a row lock so a double click can never pay twice.
     * The amount always comes from the database.
     *
     * To connect a real gateway (Razorpay, Stripe ...) call it here before the update().
     */
    public static function pay(Payment $payment): array
    {
        return DB::transaction(function () use ($payment) {
            $p = Payment::with('booking')->lockForUpdate()->findOrFail($payment->id);

            if (!$p->isPayable()) {
                return ['ok' => false, 'message' => 'This payment can no longer be made.'];
            }

            $p->update([
                'payment_status' => 'Paid',
                'transaction_id' => 'TXN' . strtoupper(Str::random(12)),
                'payment_date'   => now()->toDateString(),
            ]);
            if ($p->booking->status === 'Pending') {
                $p->booking->update(['status' => 'Confirmed']);
            }
            return ['ok' => true, 'message' => 'Payment of ₹' . number_format($p->amount, 2) . ' done. Your booking is confirmed.'];
        });
    }
}
