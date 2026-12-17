@extends('layouts.app')
@section('title','Reports')
@section('content')
<h3 class="mb-3">Reports</h3>
<form class="row g-2 mb-4" method="GET">
    <div class="col-md-3"><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <div class="col-md-3"><button class="btn btn-primary">Generate</button> <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary">Reset</a> <button type="button" onclick="window.print()" class="btn btn-outline-dark">Print</button></div>
</form>
@include('partials.chart_assets')
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Bookings per day <small class="text-muted ms-2">{{ $graphRange }}</small></div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['bookings']) }}"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Revenue per day (Paid) <small class="text-muted ms-2">{{ $graphRange }}</small></div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="{{ json_encode($charts['revenue']) }}"></canvas></div></div></div></div>
</div>
<div class="row g-4">
<div class="col-md-6"><div class="card"><div class="card-header">Booking Report — Total: {{ $totalBookings }}</div>
<table class="table mb-0"><thead><tr><th>Status</th><th>Count</th><th>Value</th></tr></thead><tbody>
@foreach($byStatus as $r)<tr><td>{{ $r->status }}</td><td>{{ $r->c }}</td><td>₹{{ number_format($r->s,2) }}</td></tr>@endforeach</tbody></table></div></div>
<div class="col-md-6"><div class="card"><div class="card-header">Payment Report</div>
<table class="table mb-0"><thead><tr><th>Status</th><th>Count</th><th>Amount</th></tr></thead><tbody>
@foreach($payByStatus as $r)<tr><td>{{ $r->payment_status }}</td><td>{{ $r->c }}</td><td>₹{{ number_format($r->s,2) }}</td></tr>@endforeach</tbody></table></div></div>
<div class="col-12"><div class="card"><div class="card-header">Room Availability Today ({{ now()->format('d M Y') }})</div>
<div class="card-body d-flex flex-wrap gap-2">
@foreach($rooms as $r)<span class="badge fs-6 text-bg-{{ ['Available'=>'success','Occupied'=>'danger','Maintenance'=>'secondary'][$r->state] }}">{{ $r->room_number }} · {{ $r->category->category_name }} · {{ $r->state }}</span>@endforeach
</div></div></div>
</div>
@endsection
