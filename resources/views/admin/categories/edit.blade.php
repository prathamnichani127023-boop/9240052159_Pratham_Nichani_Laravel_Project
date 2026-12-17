@extends('layouts.app')
@section('title','Edit Category')
@section('content')
<div class="card col-md-6"><div class="card-header">Edit Category</div><div class="card-body">
<form method="POST" action="{{ route('admin.categories.update',$category) }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Name</label><input name="category_name" value="{{ old('category_name',$category->category_name) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description',$category->description) }}</textarea></div>
    <button class="btn btn-primary">Update</button> <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Back</a>
</form></div></div>
@endsection
