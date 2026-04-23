<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalTransactions = Booking::query()->count();
        $totalUsers = User::query()->where('role', 'user')->count();
        $activeMovies = Movie::query()->where('status', 'now_showing')->where('is_active', true)->count();
        $todayRevenue = Booking::query()
            ->where('payment_status', 'paid')
            ->whereDate('paid_at', now()->toDateString())
            ->sum('total');

        $days = collect(range(6, 0))->map(fn ($offset) => Carbon::now()->subDays($offset));
        $salesChart = $days->map(function (Carbon $day): array {
            $total = Booking::query()
                ->where('payment_status', 'paid')
                ->whereDate('paid_at', $day->toDateString())
                ->sum('total');

            return [
                'label' => $day->format('d M'),
                'total' => (float) $total,
            ];
        });

        return view('admin.dashboard', [
            'totalTransactions' => $totalTransactions,
            'totalUsers' => $totalUsers,
            'activeMovies' => $activeMovies,
            'todayRevenue' => $todayRevenue,
            'salesChart' => $salesChart,
        ]);
    }
}
