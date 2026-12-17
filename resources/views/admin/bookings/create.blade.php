@extends('layouts.app')
@section('title','Add Booking')
@section('content')
<div class="card col-md-9"><div class="card-header">Add Booking</div><div class="card-body">
@include('partials.booking_form', ['action'=>route('admin.bookings.store'),'method'=>'POST','admin'=>true,'isNew'=>true])
</div></div>
@endsection
