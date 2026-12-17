@extends('layouts.app')
@section('title','Payments')
@section('content')
<h3 class="mb-3">My Payments</h3>
<div class="stats mb-4">
    <div class="stat-card" style="--g1:#f97316;--g2:#f59e0b"><div class="k">Amount due</div><div class="v">₹{{ number_format($due,2) }}</div><span class="ico">⏳</span></div>
    <div class="stat-card" style="--g1:#10b981;--g2:#14b8a6"><div class="k">Total paid</div><div class="v">₹{{ number_format($paid,2) }}</div><span class="ico">✅</span></div>
</div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-3">
    <select name="payment_status" class="form-select" onchange="this.form.submit()">
        <option value="">All statuses</option>
        @foreach(['Pending','Paid','Failed','Refunded'] as $s)<option {{ request('payment_status') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
    </select></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Booking</th><th>Room</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($payments as $p)
<tr><td><a href="{{ route('user.bookings.show',$p->booking) }}" class="fw-semibold text-decoration-none">#{{ $p->booking_id }}</a></td>
<td>{{ $p->booking->room->room_number }}</td><td class="fw-semibold">₹{{ number_format($p->amount,2) }}</td><td>{{ $p->payment_method }}</td>
<td><span class="badge text-bg-{{ $p->badge() }}">{{ $p->payment_status }}</span></td>
<td>{{ $p->payment_date ? $p->payment_date->format('d M Y') : '—' }}</td>
<td class="text-nowrap">
@if($p->isPayable())<a href="{{ route('user.payments.show',$p) }}" class="btn btn-sm btn-primary">Pay now</a>
@else<a href="{{ route('user.payments.show',$p) }}" class="btn btn-sm btn-outline-secondary">{{ $p->payment_status === 'Paid' ? 'Receipt' : 'View' }}</a>@endif</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">No payments found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
