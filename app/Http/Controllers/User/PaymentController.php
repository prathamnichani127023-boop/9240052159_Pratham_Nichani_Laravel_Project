<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function own(Payment $payment): Payment
    {
        $payment->loadMissing('booking.room.category');
        abort_unless($payment->booking->user_id === auth()->id(), 403);
        return $payment;
    }

    public function index(Request $r)
    {
        $mine = fn () => Payment::whereHas('booking', fn ($q) => $q->where('user_id', auth()->id()));

        $payments = $mine()->with('booking.room')
            ->when($r->filled('payment_status'), fn ($q) => $q->where('payment_status', $r->payment_status))
            ->latest()->paginate(10)->withQueryString();

        $due  = $mine()->whereIn('payment_status', Payment::PAYABLE)
            ->whereHas('booking', fn ($q) => $q->whereIn('status', ['Pending', 'Confirmed', 'Checked In']))->sum('amount');
        $paid = $mine()->where('payment_status', 'Paid')->sum('amount');

        return view('user.payments.index', compact('payments', 'due', 'paid'));
    }

    public function show(Payment $payment)
    {
        $this->own($payment);
        return view('user.payments.show', compact('payment'));
    }

    public function pay(Payment $payment)
    {
        $this->own($payment);
        $result = PaymentService::pay($payment);
        return redirect()->route('user.payments.show', $payment)->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
