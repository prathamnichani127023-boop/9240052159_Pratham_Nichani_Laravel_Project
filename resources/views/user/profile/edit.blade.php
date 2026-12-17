@extends('layouts.app')
@section('title','Profile')
@section('content')
<div class="row g-4">
<div class="col-md-6"><div class="card"><div class="card-header">Profile</div><div class="card-body">
<form method="POST" action="{{ route('user.profile.update') }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Name</label><input name="name" value="{{ old('name',$user->name) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone',$user->phone) }}" class="form-control" required></div>
    <button class="btn btn-primary">Update Profile</button>
</form></div></div></div>
<div class="col-md-6"><div class="card"><div class="card-header">Change Password</div><div class="card-body">
<form method="POST" action="{{ route('user.profile.password') }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    <button class="btn btn-warning">Change Password</button>
</form></div></div></div>
</div>
@endsection
