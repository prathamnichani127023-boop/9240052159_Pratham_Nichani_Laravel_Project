@extends('layouts.app')
@section('title','Booking #'.$booking->id)
@section('content')
<div class="card col-md-8"><div class="card-header d-flex justify-content-between">Booking #{{ $booking->id }} <span class="badge text-bg-{{ $booking->badge() }}">{{ $booking->status }}</span></div>
<div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-4">Guest</dt><dd class="col-sm-8">{{ $booking->guest_name }} ({{ $booking->contact }})</dd>
    <dt class="col-sm-4">Room</dt><dd class="col-sm-8">{{ $booking->room->room_number }} ({{ $booking->room->category->category_name }})</dd>
    <dt class="col-sm-4">Stay</dt><dd class="col-sm-8">{{ $booking->check_in->format('d M Y') }} → {{ $booking->check_out->format('d M Y') }} ({{ $booking->nights }} nights)</dd>
    <dt class="col-sm-4">Guests</dt><dd class="col-sm-8">{{ $booking->guests }}</dd>
    <dt class="col-sm-4">Total Cost</dt><dd class="col-sm-8">₹{{ number_format($booking->total_cost,2) }}</dd>
    <dt class="col-sm-4">Payment</dt><dd class="col-sm-8">{{ $booking->payment ? $booking->payment->payment_method.' — '.$booking->payment->payment_status : '—' }}</dd>
</dl></div>
<div class="card-footer">
@if($booking->payment && $booking->payment->isPayable())<a href="{{ route('user.payments.show',$booking->payment) }}" class="btn btn-success">Pay now</a>
@elseif($booking->payment)<a href="{{ route('user.payments.show',$booking->payment) }}" class="btn btn-outline-success">Payment details</a>@endif
@if(in_array($booking->status,['Pending','Confirmed']))<a href="{{ route('user.bookings.edit',$booking) }}" class="btn btn-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('user.bookings.cancel',$booking) }}" onsubmit="return confirm('Cancel this booking?')">@csrf @method('PATCH')<button class="btn btn-danger">Cancel Booking</button></form>@endif
<a href="{{ route('user.bookings.index') }}" class="btn btn-outline-secondary">Back</a></div></div>
@endsection
