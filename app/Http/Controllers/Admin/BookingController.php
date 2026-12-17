<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Room, User};
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $r)
    {
        $bookings = Booking::with(['room', 'user'])->filter($r)->latest()->paginate(10)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create(Request $r)
    {
        $booking = new Booking(['room_id' => $r->room_id, 'guests' => 1]);
        return view('admin.bookings.create', [
            'booking'   => $booking,
            'rooms'     => Room::with('category')->where('status', 'Available')->orderBy('room_number')->get(),
            'customers' => User::where('role', 'user')->orderBy('name')->get(['id', 'name', 'phone']),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate(BookingService::rules(true) + [
            'user_id'        => 'required|exists:users,id,role,user',
            'status'         => 'required|in:Pending,Confirmed,Checked In',
            'payment_method' => 'required|in:Cash,UPI,Card',
        ]);
        $userId = (int) $data['user_id'];
        $method = $data['payment_method'];
        unset($data['user_id'], $data['payment_method']);

        $booking = BookingService::save(null, $data, $userId, $method);
        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking created. Total: ₹' . number_format($booking->total_cost, 2));
    }

    public function show(Booking $booking)
    {
        $booking->load(['room.category', 'user', 'payment']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', ['booking' => $booking, 'rooms' => Room::with('category')->orderBy('room_number')->get()]);
    }

    public function update(Request $r, Booking $booking)
    {
        $data = $r->validate(BookingService::rules(false) + ['status' => 'required|in:' . implode(',', Booking::STATUSES)]);
        $wasCancelled = $booking->status === 'Cancelled';
        $saved = BookingService::save($booking, $data, $booking->user_id);
        if ($saved->status === 'Cancelled' && !$wasCancelled) BookingService::cancel($saved);
        return redirect()->route('admin.bookings.show', $booking)->with('success', 'Booking updated.');
    }

    public function status(Request $r, Booking $booking)
    {
        $r->validate(['status' => 'required|in:Confirmed,Cancelled,Checked In,Checked Out']);
        if ($r->status === 'Cancelled') {
            BookingService::cancel($booking);
        } else {
            // re-activating a cancelled booking must re-check availability
            if ($booking->status === 'Cancelled' && !BookingService::isAvailable($booking->room_id, $booking->check_in, $booking->check_out, $booking->id)) {
                return back()->with('error', 'Room is no longer available for these dates.');
            }
            $booking->update(['status' => $r->status]);
        }
        return back()->with('success', "Booking marked as {$r->status}.");
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }
}
