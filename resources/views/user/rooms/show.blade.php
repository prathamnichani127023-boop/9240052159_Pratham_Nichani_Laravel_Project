@extends('layouts.app')
@section('title','Room '.$room->room_number)
@section('content')
<div class="card col-md-8"><div class="card-body">
    <h4>Room {{ $room->room_number }} <span class="badge text-bg-{{ $room->status==='Available'?'success':'secondary' }}">{{ $room->status }}</span></h4>
    <p class="text-muted">{{ $room->category->category_name }} · up to {{ $room->capacity }} guests · ₹{{ number_format($room->price,2) }} / night</p>
    <p>{{ $room->description }}</p>
    <h6>Already booked dates</h6>
    @forelse($booked as $b)<div class="small">{{ $b->check_in->format('d M Y') }} → {{ $b->check_out->format('d M Y') }}</div>@empty<div class="small text-muted">No upcoming bookings — fully free.</div>@endforelse
    <div class="mt-3">@if($room->status==='Available')<a href="{{ route('user.bookings.create',['room_id'=>$room->id]) }}" class="btn btn-primary">Book this room</a>@endif
    <a href="{{ route('user.rooms.index') }}" class="btn btn-outline-secondary">Back</a></div>
</div></div>
@endsection
