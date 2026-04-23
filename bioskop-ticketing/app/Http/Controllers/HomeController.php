<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Promo;
use App\Models\Schedule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $nowShowing = Movie::query()
            ->nowShowing()
            ->latest('release_date')
            ->take(6)
            ->get();

        $upcoming = Movie::query()
            ->upcoming()
            ->orderBy('release_date')
            ->take(6)
            ->get();

        $promos = Promo::query()
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->latest()
            ->take(3)
            ->get();

        $nearestSchedules = Schedule::query()
            ->with(['movie', 'studio.cinema'])
            ->whereDate('show_date', '>=', now()->toDateString())
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->take(8)
            ->get();

        return view('home', compact('nowShowing', 'upcoming', 'promos', 'nearestSchedules'));
    }
}
