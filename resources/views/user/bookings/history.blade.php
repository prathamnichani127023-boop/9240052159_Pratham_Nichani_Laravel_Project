@extends('layouts.app')
@section('title','Booking History')
@section('content')
<h3 class="mb-3">Booking History</h3>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>#</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Payment</th></tr></thead><tbody>
@forelse($bookings as $b)
<tr><td>{{ $b->id }}</td><td>{{ $b->room->room_number }}</td><td>{{ $b->check_in->format('d M Y') }} → {{ $b->check_out->format('d M Y') }}</td><td>₹{{ number_format($b->total_cost,2) }}</td>
<td><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></td><td>{{ $b->payment ? $b->payment->payment_method.' — '.$b->payment->payment_status : '—' }}</td></tr>
@empty<tr><td colspan="6" class="text-center text-muted">No previous bookings.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection
