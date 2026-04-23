<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $schedules = Schedule::query()
            ->with(['movie', 'studio.cinema'])
            ->when($request->filled('movie'), fn ($query) => $query->where('movie_id', $request->integer('movie')))
            ->latest('show_date')
            ->latest('show_time')
            ->paginate(12)
            ->withQueryString();

        $movies = Movie::query()->orderBy('title')->get(['id', 'title']);

        return view('admin.schedules.index', compact('schedules', 'movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $movies = Movie::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']);
        $studios = Studio::query()->with('cinema')->orderBy('name')->get();

        return view('admin.schedules.create', compact('movies', 'studios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validatedPayload($request);
        Schedule::create($payload);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule): View
    {
        $schedule->load(['movie', 'studio.cinema']);

        return view('admin.schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule): View
    {
        $movies = Movie::query()->where('is_active', true)->orderBy('title')->get(['id', 'title']);
        $studios = Studio::query()->with('cinema')->orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'movies', 'studios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $payload = $this->validatedPayload($request, $schedule);
        $schedule->update($payload);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function validatedPayload(Request $request, ?Schedule $schedule = null): array
    {
        $scheduleId = $schedule?->id;

        return $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'studio_id' => ['required', 'exists:studios,id'],
            'show_date' => ['required', 'date'],
            'show_time' => [
                'required',
                Rule::unique('schedules')
                    ->ignore($scheduleId)
                    ->where(fn ($query) => $query
                        ->where('studio_id', $request->input('studio_id'))
                        ->where('show_date', $request->input('show_date'))),
            ],
            'price' => ['required', 'numeric', 'min:1000'],
        ], [
            'show_time.unique' => 'Studio sudah memiliki jadwal di tanggal dan jam tersebut.',
        ]);
    }
}
