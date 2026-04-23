<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovieController extends Controller
{
    public function index(Request $request): View
    {
        $query = Movie::query()->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('genre', 'like', "%{$search}%")
                    ->orWhere('synopsis', 'like', "%{$search}%");
            });
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->string('genre')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $movies = $query
            ->orderByRaw("FIELD(status, 'now_showing', 'upcoming')")
            ->latest('release_date')
            ->paginate(12)
            ->withQueryString();

        $genres = Movie::query()
            ->where('is_active', true)
            ->select('genre')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        return view('movies.index', compact('movies', 'genres'));
    }

    public function show(Movie $movie): View
    {
        $movie->load([
            'schedules' => function ($query): void {
                $query->with('studio.cinema')
                    ->whereDate('show_date', '>=', now()->toDateString())
                    ->orderBy('show_date')
                    ->orderBy('show_time');
            },
        ]);

        $cities = $movie->schedules
            ->map(fn ($schedule) => $schedule->studio->cinema->city)
            ->unique()
            ->values();

        $todaySchedules = $movie->schedules
            ->where('show_date', now()->toDateString())
            ->values();

        return view('movies.show', compact('movie', 'cities', 'todaySchedules'));
    }
}
