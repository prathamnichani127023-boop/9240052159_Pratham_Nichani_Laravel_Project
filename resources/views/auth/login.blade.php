@extends('layouts.auth')
@section('title','Login')
@section('content')
<h3 class="mb-1">Welcome back 👋</h3><p class="text-secondary mb-4">Login to continue to your dashboard.</p>
<form method="POST" action="{{ url('/login') }}">@csrf
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" required autofocus></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="••••••••" required></div>
    <div class="form-check mb-4"><input type="checkbox" name="remember" class="form-check-input" id="rem"><label for="rem" class="form-check-label">Remember me</label></div>
    <button class="btn btn-primary w-100 py-2">Login</button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">New here? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Create an account</a></p>
@endsection
