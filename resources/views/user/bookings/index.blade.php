@extends('layouts.app')
@section('title','My Bookings')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>My Bookings</h3><a href="{{ route('user.bookings.create') }}" class="btn btn-primary">+ New Booking</a></div>
@include('partials.booking_filter')
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)
<tr><td>{{ $b->id }}</td><td>{{ $b->guest_name }}</td><td>{{ $b->room->room_number }}</td><td>{{ $b->check_in->format('d M Y') }}</td><td>{{ $b->check_out->format('d M Y') }}</td>
<td>₹{{ number_format($b->total_cost,2) }}</td><td><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></td>
<td class="text-nowrap"><a href="{{ route('user.bookings.show',$b) }}" class="btn btn-sm btn-outline-secondary">View</a>
@if($b->payment && $b->payment->isPayable())<a href="{{ route('user.payments.show',$b->payment) }}" class="btn btn-sm btn-success">Pay</a>@endif
@if(in_array($b->status,['Pending','Confirmed']))
<a href="{{ route('user.bookings.edit',$b) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('user.bookings.cancel',$b) }}" onsubmit="return confirm('Cancel this booking?')">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger">Cancel</button></form>@endif</td></tr>
@empty<tr><td colspan="8" class="text-center text-muted">No bookings found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection
