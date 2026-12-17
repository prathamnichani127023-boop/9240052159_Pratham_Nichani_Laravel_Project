<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Payment};
use App\Services\GraphService;

class DashboardController extends Controller
{
    public function index()
    {
        $mine = Booking::where('user_id', auth()->id());
        $myPayments = fn () => Payment::whereHas('booking', fn ($q) => $q->where('user_id', auth()->id()));
        $to = today(); $from = today()->subDays(6);   // last 7 days incl. today

        $spent = $myPayments()->where('payment_status', 'Paid')->whereDate('payment_date', '>=', $from)->whereDate('payment_date', '<=', $to)
            ->selectRaw('DATE(payment_date) AS d, SUM(amount) AS s')->groupBy('d')->pluck('s', 'd');
        $bookings = (clone $mine)->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to)
            ->selectRaw('DATE(created_at) AS d, COUNT(*) AS c')->groupBy('d')->pluck('c', 'd');

        return view('user.dashboard', [
            'total'    => (clone $mine)->count(),
            'upcoming' => (clone $mine)->whereIn('status', ['Pending', 'Confirmed'])->whereDate('check_in', '>=', today())->count(),
            'due'      => $myPayments()->whereIn('payment_status', Payment::PAYABLE)
                            ->whereHas('booking', fn ($q) => $q->whereIn('status', Booking::ACTIVE))->sum('amount'),
            'next'     => (clone $mine)->with('room')->whereIn('status', ['Pending', 'Confirmed'])->whereDate('check_in', '>=', today())->orderBy('check_in')->take(5)->get(),
            'charts'   => [
                'spending' => GraphService::config('bar', 'Spent', $from, $to, $spent, true),
                'bookings' => GraphService::config('line', 'Bookings made', $from, $to, $bookings),
            ],
        ]);
    }
}
