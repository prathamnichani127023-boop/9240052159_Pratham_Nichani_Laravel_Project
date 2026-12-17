@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h3 class="mb-4">Welcome, {{ auth()->user()->name }} 👋</h3>
<div class="stats stagger mb-4">
    <div class="stat-card" style="--g1:#6366f1;--g2:#8b5cf6;--i:0"><div class="k">Total Bookings</div><div class="v">{{ $total }}</div><span class="ico">📅</span></div>
    <div class="stat-card" style="--g1:#10b981;--g2:#14b8a6;--i:1"><div class="k">Upcoming Stays</div><div class="v">{{ $upcoming }}</div><span class="ico">🧳</span></div>
    <a href="{{ route('user.payments.index') }}" class="stat-card text-decoration-none" style="--g1:#0ea5e9;--g2:#06b6d4;--i:2"><div class="k">Amount due</div><div class="v">₹{{ number_format($due,2) }}</div><span class="ico">💳</span></a>
    <a href="{{ route('user.bookings.create') }}" class="stat-card text-decoration-none" style="--g1:#f97316;--g2:#ec4899;--i:3"><div class="k">Quick action</div><div class="v">+ Book a Room</div><span class="ico">🛎️</span></a>
</div>
@include('partials.chart_assets')
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">My spending — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['spending']) }}"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Bookings I made — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['bookings']) }}"></canvas></div></div></div></div>
</div>
<div class="card"><div class="card-header">Upcoming Bookings</div><ul class="list-group list-group-flush">
@forelse($next as $b)<li class="list-group-item d-flex justify-content-between align-items-center bg-transparent py-3"><span><b>Room {{ $b->room->room_number }}</b> <span class="text-secondary ms-2">{{ $b->check_in->format('d M') }} → {{ $b->check_out->format('d M Y') }}</span></span><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></li>
@empty<li class="list-group-item text-muted bg-transparent py-4 text-center">No upcoming bookings.</li>@endforelse</ul></div>
@endsection
