@extends('layouts.app')
@section('title', $booking->exists ? 'Edit Booking' : 'Book Room')
@section('content')
<div class="card col-md-9"><div class="card-header">{{ $booking->exists ? 'Edit Booking #'.$booking->id : 'Book a Room' }}</div><div class="card-body">
@include('partials.booking_form', [
    'action' => $booking->exists ? route('user.bookings.update',$booking) : route('user.bookings.store'),
    'method' => $booking->exists ? 'PUT' : 'POST', 'admin' => false, 'isNew' => !$booking->exists])
</div></div>
@endsection
