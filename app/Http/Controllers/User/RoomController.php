<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Category, Room};
use App\Services\BookingService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['check_in' => 'nullable|date', 'check_out' => 'nullable|date|after:check_in']);
        $rooms = Room::with('category')
            ->when($r->filled('category_id'), fn ($q) => $q->where('category_id', $r->category_id))
            ->when($r->filled('guests'), fn ($q) => $q->where('capacity', '>=', (int) $r->guests))
            ->orderBy('price')->get();

        $checking = $r->filled('check_in') && $r->filled('check_out');
        $rooms->each(function ($room) use ($r, $checking) {
            $room->is_free = $room->status === 'Available'
                && (!$checking || BookingService::isAvailable($room->id, $r->check_in, $r->check_out));
        });
        return view('user.rooms.index', ['rooms' => $rooms, 'categories' => Category::all(), 'checking' => $checking]);
    }

    public function show(Room $room)
    {
        $room->load('category');
        $booked = $room->bookings()->whereIn('status', ['Pending', 'Confirmed', 'Checked In'])
            ->whereDate('check_out', '>=', today())->orderBy('check_in')->get(['check_in', 'check_out']);
        return view('user.rooms.show', compact('room', 'booked'));
    }
}
