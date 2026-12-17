<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Room};
use Illuminate\Http\Request;

class RoomController extends Controller
{
    private function rules(?Room $room = null): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'room_number' => 'required|string|max:20|unique:rooms,room_number' . ($room ? ',' . $room->id : ''),
            'price'       => 'required|numeric|min:1|max:99999999',
            'capacity'    => 'required|integer|min:1|max:20',
            'description' => 'nullable|string',
            'status'      => 'required|in:Available,Maintenance',
        ];
    }

    public function index(Request $r)
    {
        $rooms = Room::with('category')
            ->when($r->filled('q'), fn ($q) => $q->where('room_number', 'like', '%' . $r->q . '%'))
            ->when($r->filled('category_id'), fn ($q) => $q->where('category_id', $r->category_id))
            ->orderBy('room_number')->paginate(10)->withQueryString();
        return view('admin.rooms.index', ['rooms' => $rooms, 'categories' => Category::all()]);
    }

    public function create() { return view('admin.rooms.form', ['room' => new Room, 'categories' => Category::all()]); }

    public function store(Request $r)
    {
        Room::create($r->validate($this->rules()));
        return redirect()->route('admin.rooms.index')->with('success', 'Room added.');
    }

    public function edit(Room $room) { return view('admin.rooms.form', ['room' => $room, 'categories' => Category::all()]); }

    public function update(Request $r, Room $room)
    {
        $room->update($r->validate($this->rules($room)));
        return redirect()->route('admin.rooms.index')->with('success', 'Room updated.');
    }

    public function toggle(Room $room)
    {
        $room->update(['status' => $room->status === 'Available' ? 'Maintenance' : 'Available']);
        return back()->with('success', 'Room availability updated.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->exists()) {
            return back()->with('error', 'Cannot delete a room that has bookings. Mark it as Maintenance instead.');
        }
        $room->delete();
        return back()->with('success', 'Room deleted.');
    }
}
