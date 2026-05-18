<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events' => Event::count(),
            'upcoming_events' => Event::upcoming()->count(),
            'total_users' => User::count(),
            'total_bookings' => Booking::count(),
            'paid_bookings' => Booking::where('status', 'paid')->count(),
            'revenue_today' => Booking::where('status', 'paid')
                ->whereDate('paid_at', today())->sum('total_amount'),
            'revenue_month' => Booking::where('status', 'paid')
                ->whereMonth('paid_at', now()->month)->sum('total_amount'),
        ];

        $recentBookings = Booking::with(['user', 'event'])->latest()->take(10)->get();
        $topEvents = Event::withCount(['bookings' => fn($q) => $q->where('status','paid')])
            ->orderByDesc('bookings_count')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'topEvents'));
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'event'])->latest()->paginate(20);
        return view('admin.bookings', compact('bookings'));
    }

    public function users()
    {
        $users = User::withCount('bookings')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function reports()
    {
        $monthly = Booking::selectRaw('DATE_FORMAT(paid_at, "%Y-%m") as ym, SUM(total_amount) as total')
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->groupBy('ym')->orderBy('ym')->get();

        return view('admin.reports', compact('monthly'));
    }
}
