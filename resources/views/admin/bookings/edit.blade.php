@extends('layouts.app')
@section('title','Edit Booking')
@section('content')
<div class="card col-md-9"><div class="card-header">Edit Booking #{{ $booking->id }}</div><div class="card-body">
@include('partials.booking_form', ['action'=>route('admin.bookings.update',$booking),'method'=>'PUT','admin'=>true,'isNew'=>false])
</div></div>
@endsection
