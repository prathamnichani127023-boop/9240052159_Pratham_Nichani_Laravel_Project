@extends('layouts.app')
@section('title','Admin Dashboard')
@section('content')
<div class="stats stagger mb-4">
    @foreach([['Rooms',$totalRooms,'🛏️','#6366f1','#8b5cf6'],['Bookings',$totalBookings,'📅','#0ea5e9','#06b6d4'],['Pending',$pending,'⏳','#f97316','#f59e0b'],['Customers',$customers,'👥','#10b981','#14b8a6'],['Revenue (Paid)','₹'.number_format($revenue,2),'💰','#ec4899','#f43f5e']] as $i => [$l,$v,$ic,$g1,$g2])
    <div class="stat-card" style="--g1:{{ $g1 }};--g2:{{ $g2 }};--i:{{ $i }}"><div class="k">{{ $l }}</div><div class="v">{{ $v }}</div><span class="ico">{{ $ic }}</span></div>
    @endforeach
</div>
@include('partials.chart_assets')
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Revenue — last 7 days (Paid)</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['revenue']) }}"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">New bookings — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['bookings']) }}"></canvas></div></div></div></div>
</div>
<div class="card"><div class="card-header d-flex justify-content-between align-items-center">Recent Bookings <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">View all</a></div>
<div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>@forelse($recent as $b)
        <tr><td><a href="{{ route('admin.bookings.show',$b) }}" class="fw-semibold text-decoration-none">#{{ $b->id }}</a></td><td>{{ $b->guest_name }}</td><td>{{ $b->room->room_number }}</td>
        <td>{{ $b->check_in->format('d M Y') }}</td><td>{{ $b->check_out->format('d M Y') }}</td><td class="fw-semibold">₹{{ number_format($b->total_cost,2) }}</td>
        <td><span class="badge text-bg-{{ $b->badge() }}">{{ $b->status }}</span></td></tr>
    @empty<tr><td colspan="7" class="text-center text-muted py-4">No bookings yet.</td></tr>@endforelse</tbody>
</table></div></div>
@endsection
