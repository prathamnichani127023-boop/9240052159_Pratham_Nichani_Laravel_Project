<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="guest_name" value="{{ request('guest_name') }}" class="form-control" placeholder="Search guest name"></div>
    <div class="col-md-3"><input type="date" name="check_in" value="{{ request('check_in') }}" class="form-control" title="Check-in date"></div>
    <div class="col-md-3">
        <select name="status" class="form-select"><option value="">All status</option>
            @foreach(\App\Models\Booking::STATUSES as $s)<option {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid d-md-flex gap-1"><button class="btn btn-primary">Filter</button><a href="{{ url()->current() }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
