<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Payment, Room};
use App\Services\GraphService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $from = $r->input('from');
        $to   = $r->input('to');
        $range = fn ($q, $col) => $q->when($from, fn ($x) => $x->whereDate($col, '>=', $from))
                                    ->when($to, fn ($x) => $x->whereDate($col, '<=', $to));

        $byStatus = $range(Booking::query(), 'created_at')->selectRaw('status, COUNT(*) c, SUM(total_cost) s')->groupBy('status')->get();
        $payByStatus = $range(Payment::query(), 'created_at')->selectRaw('payment_status, COUNT(*) c, SUM(amount) s')->groupBy('payment_status')->get();

        $today = now()->toDateString();
        $occupiedIds = Booking::whereIn('status', Booking::ACTIVE)
            ->where('check_in', '<=', $today)->where('check_out', '>', $today)->pluck('room_id');
        $rooms = Room::with('category')->orderBy('room_number')->get()->map(function ($room) use ($occupiedIds) {
            $room->state = $room->status === 'Maintenance' ? 'Maintenance' : ($occupiedIds->contains($room->id) ? 'Occupied' : 'Available');
            return $room;
        });

        // Graph range: selected dates, default last 7 days (max 92 days)
        $gTo   = $to ? \Carbon\Carbon::parse($to)->startOfDay() : today();
        $gFrom = $from ? \Carbon\Carbon::parse($from)->startOfDay() : $gTo->copy()->subDays(6);
        if ($gFrom->gt($gTo)) $gFrom = $gTo->copy();
        if ($gFrom->diffInDays($gTo) > 91) $gFrom = $gTo->copy()->subDays(91);

        $dayBookings = Booking::whereDate('created_at', '>=', $gFrom)->whereDate('created_at', '<=', $gTo)
            ->selectRaw('DATE(created_at) AS d, COUNT(*) AS c')->groupBy('d')->pluck('c', 'd');
        $dayRevenue = Payment::where('payment_status', 'Paid')->whereDate('payment_date', '>=', $gFrom)->whereDate('payment_date', '<=', $gTo)
            ->selectRaw('DATE(payment_date) AS d, SUM(amount) AS s')->groupBy('d')->pluck('s', 'd');

        $charts = [
            'bookings' => GraphService::config('line', 'Bookings', $gFrom, $gTo, $dayBookings),
            'revenue'  => GraphService::config('bar', 'Revenue', $gFrom, $gTo, $dayRevenue, true),
        ];
        $graphRange = $gFrom->format('d M Y') . ' – ' . $gTo->format('d M Y');

        return view('admin.reports', [
            'byStatus' => $byStatus, 'payByStatus' => $payByStatus, 'rooms' => $rooms, 'charts' => $charts, 'graphRange' => $graphRange,
            'totalBookings' => $byStatus->sum('c'), 'from' => $from, 'to' => $to,
        ]);
    }
}
