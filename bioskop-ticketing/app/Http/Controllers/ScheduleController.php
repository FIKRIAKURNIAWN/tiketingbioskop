<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Schedule::query()
            ->with(['movie', 'studio.cinema'])
            ->whereDate('show_date', '>=', now()->toDateString());

        if ($request->filled('movie')) {
            $query->where('movie_id', $request->integer('movie'));
        }

        if ($request->filled('date')) {
            $query->whereDate('show_date', $request->date('date'));
        }

        if ($request->filled('city')) {
            $city = $request->string('city')->toString();
            $query->whereHas('studio.cinema', function ($q) use ($city): void {
                $q->where('city', $city);
            });
        }

        if ($request->filled('cinema')) {
            $query->whereHas('studio', function ($q) use ($request): void {
                $q->where('cinema_id', $request->integer('cinema'));
            });
        }

        $schedules = $query
            ->orderBy('show_date')
            ->orderBy('show_time')
            ->paginate(15)
            ->withQueryString();

        $movies = Movie::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']);
        $cinemas = Cinema::query()->orderBy('city')->orderBy('name')->get(['id', 'name', 'city']);
        $cities = Cinema::query()->select('city')->distinct()->orderBy('city')->pluck('city');

        return view('schedules.index', compact('schedules', 'movies', 'cinemas', 'cities'));
    }
}
