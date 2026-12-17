@extends('layouts.app')
@section('title','Add Customer')
@section('content')
<div class="card col-md-6"><div class="card-header">Add Customer</div><div class="card-body">
<form method="POST" action="{{ route('admin.customers.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Name</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password" required><div class="form-text">Minimum 8 characters. Share it with the customer so they can log in.</div></div>
    <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required></div>
    <button class="btn btn-primary">Add Customer</button> <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Back</a>
</form></div></div>
@endsection
