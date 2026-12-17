@extends('layouts.app')
@section('title','Rooms')
@section('content')
<form class="card card-body mb-4" method="GET"><div class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>{{ $c->category_name }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label">Check-in</label><input type="date" name="check_in" value="{{ request('check_in') }}" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Check-out</label><input type="date" name="check_out" value="{{ request('check_out') }}" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Guests</label><input type="number" min="1" name="guests" value="{{ request('guests') }}" class="form-control"></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Check Availability</button><a href="{{ route('user.rooms.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</div></form>
<div class="rooms-grid stagger">
@forelse($rooms as $r)
<article class="room-card g{{ $r->category_id % 4 }}" style="--i:{{ $loop->index }}">
    <div class="room-top">
        <span class="status badge text-bg-{{ $r->is_free?'success':'danger' }}" style="background:rgb(255 255 255 / .92)!important">{{ $r->is_free ? 'Available' : ($r->status==='Maintenance'?'Maintenance':'Booked') }}</span>
        <div class="cat">{{ $r->category->category_name }}</div><div class="no">Room {{ $r->room_number }}</div>
    </div>
    <div class="room-body">
        <div class="price">₹{{ number_format($r->price) }} <small>/ night</small></div>
        <div class="chips"><span class="chip">👥 up to {{ $r->capacity }}</span><span class="chip">{{ $r->category->category_name }}</span></div>
        <p class="small text-secondary mb-0">{{ \Illuminate\Support\Str::limit($r->description, 90) }}</p>
    </div>
    <div class="room-foot">
        <a href="{{ route('user.rooms.show',$r) }}" class="btn btn-outline-secondary btn-sm flex-fill">Details</a>
        @if($r->is_free)<a href="{{ route('user.bookings.create',['room_id'=>$r->id,'check_in'=>request('check_in'),'check_out'=>request('check_out')]) }}" class="btn btn-primary btn-sm flex-fill">Book now</a>@endif
    </div>
</article>
@empty<p class="text-muted">No rooms found.</p>@endforelse
</div>
@endsection
