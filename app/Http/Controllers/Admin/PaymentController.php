<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $payments = Payment::with('booking.room')
            ->when($r->filled('payment_status'), fn ($q) => $q->where('payment_status', $r->payment_status))
            ->latest()->paginate(10)->withQueryString();
        return view('admin.payments.index', compact('payments'));
    }

    public function update(Request $r, Payment $payment)
    {
        $d = $r->validate([
            'payment_status' => 'required|in:Pending,Paid,Failed,Refunded',
            'payment_method' => 'required|in:Cash,UPI,Card',
        ]);
        $d['payment_date'] = $d['payment_status'] === 'Paid' ? now()->toDateString() : $payment->payment_date;
        $payment->update($d);
        return back()->with('success', 'Payment updated.');
    }
}
