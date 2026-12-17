<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Room};
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function own(Booking $booking): Booking
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        return $booking;
    }

    public function index(Request $r)
    {
        $bookings = Booking::with(['room', 'payment'])->where('user_id', auth()->id())->filter($r)->latest()->paginate(10)->withQueryString();
        return view('user.bookings.index', compact('bookings'));
    }

    public function history(Request $r)
    {
        $bookings = Booking::with(['room', 'payment'])->where('user_id', auth()->id())
            ->where(fn ($q) => $q->whereIn('status', ['Cancelled', 'Checked Out'])->orWhereDate('check_out', '<', today()))
            ->latest()->paginate(10);
        return view('user.bookings.history', compact('bookings'));
    }

    public function create(Request $r)
    {
        $booking = new Booking(['room_id' => $r->room_id, 'guest_name' => auth()->user()->name, 'contact' => auth()->user()->phone, 'guests' => 1]);
        return view('user.bookings.form', ['booking' => $booking, 'rooms' => Room::where('status', 'Available')->orderBy('room_number')->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate(BookingService::rules(true) + ['payment_method' => 'required|in:Cash,UPI,Card']);
        $method = $data['payment_method']; unset($data['payment_method']);
        $booking = BookingService::save(null, $data, auth()->id(), $method);
        return redirect()->route('user.bookings.show', $booking)->with('success', 'Booking created successfully! Total: ₹' . number_format($booking->total_cost, 2));
    }

    public function show(Booking $booking)
    {
        $this->own($booking)->load(['room.category', 'payment']);
        return view('user.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        $this->own($booking);
        if (!in_array($booking->status, ['Pending', 'Confirmed']) || $booking->check_in->isPast()) {
            return redirect()->route('user.bookings.show', $booking)->with('error', 'This booking can no longer be edited.');
        }
        return view('user.bookings.form', ['booking' => $booking, 'rooms' => Room::where('status', 'Available')->orWhere('id', $booking->room_id)->orderBy('room_number')->get()]);
    }

    public function update(Request $r, Booking $booking)
    {
        $this->own($booking);
        abort_unless(in_array($booking->status, ['Pending', 'Confirmed']), 403);
        $data = $r->validate(BookingService::rules(true));
        BookingService::save($booking, $data, auth()->id());
        return redirect()->route('user.bookings.show', $booking)->with('success', 'Booking updated.');
    }

    public function cancel(Booking $booking)
    {
        $this->own($booking);
        if (!in_array($booking->status, ['Pending', 'Confirmed'])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }
        BookingService::cancel($booking);
        return redirect()->route('user.bookings.index')->with('success', 'Booking cancelled.');
    }
}
