{{-- vars: $booking, $rooms, $action, $method, $admin (bool), $isNew (bool) --}}
<form method="POST" action="{{ $action }}" data-booking-form>@csrf @if($method !== 'POST') @method($method) @endif
<div class="row">
    @if($admin && $isNew)
    <div class="col-md-12 mb-3">
        <label class="form-label">Customer</label>
        <select name="user_id" class="form-select" required data-customer-select>
            <option value="">-- select customer --</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" data-name="{{ $c->name }}" data-phone="{{ $c->phone }}" {{ old('user_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->phone }})</option>
            @endforeach
        </select>
        <div class="form-text">The booking is linked to this customer's account. <a href="{{ route('admin.customers.create') }}">+ Add a new customer</a></div>
    </div>
    @endif
    <div class="col-md-6 mb-3">
        <label class="form-label">Room</label>
        <select name="room_id" class="form-select" required>
            <option value="">-- select room --</option>
            @foreach($rooms as $r)
                <option value="{{ $r->id }}" data-price="{{ $r->price }}" data-cap="{{ $r->capacity }}" {{ old('room_id', $booking->room_id) == $r->id ? 'selected' : '' }}>
                    Room {{ $r->room_number }} — {{ $r->category->category_name ?? '' }} (₹{{ number_format($r->price) }}/night, max {{ $r->capacity }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3"><label class="form-label">Guest Name</label><input name="guest_name" class="form-control" value="{{ old('guest_name', $booking->guest_name) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Contact</label><input name="contact" class="form-control" value="{{ old('contact', $booking->contact) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Number of Guests</label><input type="number" min="1" name="guests" class="form-control" value="{{ old('guests', $booking->guests ?? 1) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Check-in</label><input type="date" name="check_in" class="form-control" value="{{ old('check_in', optional($booking->check_in)->format('Y-m-d') ?? request('check_in')) }}" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Check-out</label><input type="date" name="check_out" class="form-control" value="{{ old('check_out', optional($booking->check_out)->format('Y-m-d') ?? request('check_out')) }}" required></div>
    @if($admin)
        <div class="col-md-6 mb-3"><label class="form-label">Status</label>
            <select name="status" class="form-select">@foreach(($isNew ? ['Pending','Confirmed','Checked In'] : \App\Models\Booking::STATUSES) as $s)<option {{ old('status', $booking->status ?? ($isNew ? 'Confirmed' : null)) === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach</select>
        </div>
        @if($isNew)
        <div class="col-md-6 mb-3"><label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select">@foreach(['Cash','UPI','Card'] as $m)<option {{ old('payment_method') === $m ? 'selected' : '' }}>{{ $m }}</option>@endforeach</select>
        </div>
        @endif
    @elseif($isNew)
        <div class="col-md-6 mb-3"><label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select">@foreach(['Cash','UPI','Card'] as $m)<option {{ old('payment_method') === $m ? 'selected' : '' }}>{{ $m }}</option>@endforeach</select>
        </div>
    @endif
</div>
<div class="summary"><div>Nights<br><b id="sumNights">—</b></div><div>Estimated total<br><b id="sumTotal">—</b></div><div class="err" id="sumErr" hidden></div></div>
<button class="btn btn-primary">Save</button>
<a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Back</a>
</form>
