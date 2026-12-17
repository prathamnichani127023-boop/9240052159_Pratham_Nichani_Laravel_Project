@extends('layouts.app')
@section('title','Payment · Booking #'.$payment->booking_id)
@section('content')
@php $b = $payment->booking; $canPay = $payment->isPayable(); @endphp
<div class="row g-4">
<div class="col-lg-5"><div class="card h-100">
    <div class="card-header d-flex justify-content-between">Booking #{{ $b->id }} <span class="badge text-bg-{{ $payment->badge() }}">{{ $payment->payment_status }}</span></div>
    <div class="card-body"><dl class="row mb-0">
        <dt class="col-5">Room</dt><dd class="col-7">{{ $b->room->room_number }} ({{ $b->room->category->category_name }})</dd>
        <dt class="col-5">Stay</dt><dd class="col-7">{{ $b->check_in->format('d M Y') }} → {{ $b->check_out->format('d M Y') }} ({{ $b->nights }} nights)</dd>
        <dt class="col-5">Booking status</dt><dd class="col-7"><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></dd>
        <dt class="col-5">Amount</dt><dd class="col-7 fs-5 fw-bold">₹{{ number_format($payment->amount,2) }}</dd>
        @if($payment->payment_status === 'Paid')
        <dt class="col-5">Method</dt><dd class="col-7">{{ $payment->payment_method }}</dd>
        <dt class="col-5">Paid on</dt><dd class="col-7">{{ optional($payment->payment_date)->format('d M Y') }}</dd>
        <dt class="col-5">Transaction ID</dt><dd class="col-7"><code>{{ $payment->transaction_id ?? '—' }}</code></dd>
        @endif
    </dl></div>
    <div class="card-footer">
        @if($payment->payment_status === 'Paid')<button type="button" onclick="window.print()" class="btn btn-outline-dark">Print receipt</button>@endif
        <a href="{{ route('user.payments.index') }}" class="btn btn-outline-secondary">All payments</a>
    </div>
</div></div>

<div class="col-lg-7">
@if($canPay)
<div class="card"><div class="card-header">Make Payment</div><div class="card-body text-center py-5">
    <div class="text-secondary">Amount to pay</div>
    <div class="display-5 fw-bold mb-4">₹{{ number_format($payment->amount,2) }}</div>
    <form method="POST" action="{{ route('user.payments.pay',$payment) }}" onsubmit="this.querySelector('button').disabled=true">@csrf
        <button class="btn btn-success btn-lg px-5">Pay ₹{{ number_format($payment->amount,2) }}</button>
    </form>
</div></div>
@elseif($payment->payment_status === 'Paid')
<div class="alert alert-success">Payment received. Thank you!</div>
@elseif($payment->payment_status === 'Refunded')
<div class="alert alert-secondary">This payment was refunded.</div>
@else
<div class="alert alert-secondary">This payment can no longer be made because the booking is <b>{{ $b->status }}</b>.</div>
@endif
</div>
</div>
@endsection
