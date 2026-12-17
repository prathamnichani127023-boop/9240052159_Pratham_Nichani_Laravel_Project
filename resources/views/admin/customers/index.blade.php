@extends('layouts.app')
@section('title','Customers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Customers</h3><a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ Add Customer</a></div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, email or phone"></div><div class="col-md-2"><button class="btn btn-secondary">Search</button></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th></th></tr></thead><tbody>
@forelse($customers as $c)
<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone }}</td><td>{{ $c->bookings_count }}</td><td>{{ $c->created_at->format('d M Y') }}</td>
<td class="text-nowrap"><a href="{{ route('admin.customers.edit',$c) }}" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="{{ route('admin.customers.destroy',$c) }}" onsubmit="return confirm('Delete this customer?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted">No customers found.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $customers->links('pagination::bootstrap-5') }}</div>
@endsection
