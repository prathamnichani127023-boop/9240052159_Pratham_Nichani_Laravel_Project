@extends('layouts.app')
@section('title','Payments')
@section('content')
<h3 class="mb-3">Payments</h3>
<form class="row g-2 mb-3" method="GET"><div class="col-md-3"><select name="payment_status" class="form-select"><option value="">All status</option>@foreach(['Pending','Paid','Failed','Refunded'] as $s)<option {{ request('payment_status')===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div><div class="col-md-2"><button class="btn btn-secondary">Filter</button></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Booking</th><th>Guest</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
@forelse($payments as $p)
<tr>
<td>{{ $p->id }}</td><td><a href="{{ route('admin.bookings.show',$p->booking_id) }}">#{{ $p->booking_id }}</a></td><td>{{ $p->booking->guest_name }}</td><td>₹{{ number_format($p->amount,2) }}</td>
<td><select form="pf{{ $p->id }}" name="payment_method" class="form-select form-select-sm">@foreach(['Cash','UPI','Card'] as $m)<option {{ $p->payment_method===$m?'selected':'' }}>{{ $m }}</option>@endforeach</select></td>
<td><select form="pf{{ $p->id }}" name="payment_status" class="form-select form-select-sm">@foreach(['Pending','Paid','Failed','Refunded'] as $s)<option {{ $p->payment_status===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></td>
<td>{{ optional($p->payment_date)->format('d M Y') ?? '—' }}</td><td><form id="pf{{ $p->id }}" method="POST" action="{{ route('admin.payments.update',$p) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Save</button></form></td></tr>
@empty<tr><td colspan="8" class="text-center text-muted">No payments.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
@endsection
