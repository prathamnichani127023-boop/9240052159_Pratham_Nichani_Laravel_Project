@extends('layouts.app')
@section('title', $room->exists ? 'Edit Room' : 'Add Room')
@section('content')
<div class="card col-md-8"><div class="card-header">{{ $room->exists ? 'Edit' : 'Add' }} Room</div><div class="card-body">
<form method="POST" action="{{ $room->exists ? route('admin.rooms.update',$room) : route('admin.rooms.store') }}">@csrf @if($room->exists) @method('PUT') @endif
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select" required>
        <option value="">-- select --</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id',$room->category_id)==$c->id?'selected':'' }}>{{ $c->category_name }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Room Number</label><input name="room_number" value="{{ old('room_number',$room->room_number) }}" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Price per Night (₹)</label><input type="number" step="0.01" name="price" value="{{ old('price',$room->price) }}" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" value="{{ old('capacity',$room->capacity ?? 2) }}" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['Available','Maintenance'] as $s)<option {{ old('status',$room->status)===$s?'selected':'' }}>{{ $s }}</option>@endforeach</select></div>
    <div class="col-12 mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description',$room->description) }}</textarea></div>
</div>
<button class="btn btn-primary">Save</button> <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">Back</a>
</form></div></div>
@endsection
