@extends('layouts.app')
@section('title','Booking #'.$booking->id)
@section('content')
<div class="card col-md-8"><div class="card-header d-flex justify-content-between">Booking #{{ $booking->id }} <span class="badge text-bg-{{ $booking->badge() }}">{{ $booking->status }}</span></div>
<div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-4">Guest</dt><dd class="col-sm-8">{{ $booking->guest_name }} ({{ $booking->contact }})</dd>
    <dt class="col-sm-4">Booked by</dt><dd class="col-sm-8">{{ $booking->user->name }} — {{ $booking->user->email }}</dd>
    <dt class="col-sm-4">Room</dt><dd class="col-sm-8">{{ $booking->room->room_number }} ({{ $booking->room->category->category_name }})</dd>
    <dt class="col-sm-4">Stay</dt><dd class="col-sm-8">{{ $booking->check_in->format('d M Y') }} → {{ $booking->check_out->format('d M Y') }} ({{ $booking->nights }} nights)</dd>
    <dt class="col-sm-4">Guests</dt><dd class="col-sm-8">{{ $booking->guests }}</dd>
    <dt class="col-sm-4">Total Cost</dt><dd class="col-sm-8">₹{{ number_format($booking->total_cost,2) }}</dd>
    <dt class="col-sm-4">Payment</dt><dd class="col-sm-8">@if($booking->payment){{ $booking->payment->payment_method }} — {{ $booking->payment->payment_status }}@else — @endif</dd>
</dl></div>
<div class="card-footer"><a href="{{ route('admin.bookings.edit',$booking) }}" class="btn btn-primary">Edit</a> <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Back</a></div></div>
@endsection
