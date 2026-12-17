@extends('layouts.app')
@section('title','Rooms')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Rooms</h3><a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">+ Add Room</a></div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Room number"></div>
    <div class="col-md-3"><select name="category_id" class="form-select"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>{{ $c->category_name }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-secondary">Search</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Room</th><th>Category</th><th>Price/Night</th><th>Capacity</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($rooms as $r)
<tr><td>{{ $r->room_number }}</td><td>{{ $r->category->category_name }}</td><td>₹{{ number_format($r->price,2) }}</td><td>{{ $r->capacity }}</td>
<td><span class="badge text-bg-{{ $r->status==='Available'?'success':'secondary' }}">{{ $r->status }}</span></td>
<td class="text-nowrap">
<form class="d-inline" method="POST" action="{{ route('admin.rooms.toggle',$r) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-secondary">Toggle</button></form>
<a href="{{ route('admin.rooms.edit',$r) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.rooms.destroy',$r) }}" onsubmit="return confirm('Delete this room?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach</tbody></table></div></div>
<div class="mt-3">{{ $rooms->links('pagination::bootstrap-5') }}</div>
@endsection
