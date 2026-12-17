@extends('layouts.app')
@section('title','Edit Customer')
@section('content')
<div class="card col-md-6"><div class="card-header">Edit Customer</div><div class="card-body">
<form method="POST" action="{{ route('admin.customers.update',$customer) }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Name</label><input name="name" value="{{ old('name',$customer->name) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email',$customer->email) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="{{ old('phone',$customer->phone) }}" class="form-control" required></div>
    <button class="btn btn-primary">Update</button> <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Back</a>
</form></div></div>
@endsection
