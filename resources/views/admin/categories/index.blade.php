@extends('layouts.app')
@section('title','Categories')
@section('content')
<div class="row g-4">
<div class="col-md-4"><div class="card"><div class="card-header">Add Category</div><div class="card-body">
    <form method="POST" action="{{ route('admin.categories.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Name</label><input name="category_name" value="{{ old('category_name') }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <button class="btn btn-primary">Add</button>
    </form></div></div></div>
<div class="col-md-8"><div class="card"><div class="card-header">Categories</div>
<table class="table mb-0 align-middle"><thead><tr><th>Name</th><th>Description</th><th>Rooms</th><th></th></tr></thead><tbody>
@foreach($categories as $c)
<tr><td>{{ $c->category_name }}</td><td>{{ $c->description }}</td><td>{{ $c->rooms_count }}</td>
<td class="text-nowrap"><a href="{{ route('admin.categories.edit',$c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.categories.destroy',$c) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@endforeach</tbody></table></div>
<div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div></div>
</div>
@endsection
