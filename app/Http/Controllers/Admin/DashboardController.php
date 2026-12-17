<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Payment, Room, User};
use App\Services\GraphService;

class DashboardController extends Controller
{
    public function index()
    {
        $to = today(); $from = today()->subDays(6);   // last 7 days incl. today

        $revenue = Payment::where('payment_status', 'Paid')->whereDate('payment_date', '>=', $from)->whereDate('payment_date', '<=', $to)
            ->selectRaw('DATE(payment_date) AS d, SUM(amount) AS s')->groupBy('d')->pluck('s', 'd');
        $bookings = Booking::whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)
            ->selectRaw('DATE(created_at) AS d, COUNT(*) AS c')->groupBy('d')->pluck('c', 'd');

        return view('admin.dashboard', [
            'totalRooms'    => Room::count(),
            'totalBookings' => Booking::count(),
            'pending'       => Booking::where('status', 'Pending')->count(),
            'customers'     => User::where('role', 'user')->count(),
            'revenue'       => Payment::where('payment_status', 'Paid')->sum('amount'),
            'recent'        => Booking::with('room')->latest()->take(8)->get(),
            'charts'        => [
                'revenue'  => GraphService::config('bar', 'Revenue', $from, $to, $revenue, true),
                'bookings' => GraphService::config('line', 'New bookings', $from, $to, $bookings),
            ],
        ]);
    }
}
