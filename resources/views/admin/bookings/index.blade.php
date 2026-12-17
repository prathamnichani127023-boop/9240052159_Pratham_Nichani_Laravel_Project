@extends('layouts.app')
@section('title','Bookings')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">All Bookings</h3><a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">+ Add Booking</a></div>
@include('partials.booking_filter')
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Guest</th><th>Contact</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Guests</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($bookings as $b)
<tr><td>{{ $b->id }}</td><td>{{ $b->guest_name }}</td><td>{{ $b->contact }}</td><td>{{ $b->room->room_number }}</td>
<td>{{ $b->check_in->format('d M Y') }}</td><td>{{ $b->check_out->format('d M Y') }}</td><td>{{ $b->guests }}</td><td>₹{{ number_format($b->total_cost,2) }}</td>
<td><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></td>
<td class="text-nowrap"><a href="{{ route('admin.bookings.show',$b) }}" class="btn btn-sm btn-outline-secondary">View</a>
<a href="{{ route('admin.bookings.edit',$b) }}" class="btn btn-sm btn-outline-primary">Edit</a>
@if($b->status==='Pending')<form class="d-inline" method="POST" action="{{ route('admin.bookings.status',$b) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Confirmed"><button class="btn btn-sm btn-success">Confirm</button></form>@endif
@if(in_array($b->status,['Pending','Confirmed']))<form class="d-inline" method="POST" action="{{ route('admin.bookings.status',$b) }}" onsubmit="return confirm('Cancel this booking?')">@csrf @method('PATCH')<input type="hidden" name="status" value="Cancelled"><button class="btn btn-sm btn-warning">Cancel</button></form>@endif
<form class="d-inline" method="POST" action="{{ route('admin.bookings.destroy',$b) }}" onsubmit="return confirm('Permanently delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="10" class="text-center text-muted">No bookings found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection
