<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard with stats and recent bookings.
     */
    public function index(): View
    {
        $trendEnd = today()->toDateString();
        $trendRows = Booking::query()
            ->whereBetween('booking_date', [today()->startOfMonth()->subMonths(11), $trendEnd])
            ->selectRaw("booking_date, COUNT(*) AS bookings, SUM(CASE WHEN status IN ('confirmed', 'completed') THEN total_price ELSE 0 END) AS revenue")
            ->groupBy('booking_date')
            ->get()
            ->mapWithKeys(fn (Booking $row): array => [
                $row->booking_date->toDateString() => ['b' => (int) $row->bookings, 'r' => (float) $row->revenue],
            ]);

        $todayBookings = Booking::whereDate('booking_date', today())->count();

        $monthlyRevenue = Booking::whereMonth('booking_date', now()->month)
            ->whereYear('booking_date', now()->year)
            ->whereIn('status', ['confirmed', 'completed'])
            ->sum('total_price');

        $activeFields = Field::where('is_active', true)->count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $recentBookings = Booking::with(['user', 'field'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'trendEnd', 'trendRows', 'todayBookings',
            'monthlyRevenue',
            'activeFields',
            'pendingBookings',
            'recentBookings'
        ));
    }
}
