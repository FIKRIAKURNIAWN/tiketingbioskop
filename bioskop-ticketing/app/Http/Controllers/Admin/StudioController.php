<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $studios = Studio::query()
            ->with('cinema')
            ->when($request->filled('cinema'), fn ($query) => $query->where('cinema_id', $request->integer('cinema')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $cinemas = Cinema::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.studios.index', compact('studios', 'cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $cinemas = Cinema::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.studios.create', compact('cinemas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validatedPayload($request);

        if (empty($payload['seat_total'])) {
            $payload['seat_total'] = (int) $payload['seat_rows'] * (int) $payload['seat_columns'];
        }

        Studio::create($payload);

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Studio $studio): View
    {
        $studio->load('cinema');

        return view('admin.studios.show', compact('studio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Studio $studio): View
    {
        $cinemas = Cinema::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.studios.edit', compact('studio', 'cinemas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $payload = $this->validatedPayload($request);

        if (empty($payload['seat_total'])) {
            $payload['seat_total'] = (int) $payload['seat_rows'] * (int) $payload['seat_columns'];
        }

        $studio->update($payload);

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Studio $studio): RedirectResponse
    {
        $studio->delete();

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil dihapus.');
    }

    private function validatedPayload(Request $request): array
    {
        return $request->validate([
            'cinema_id' => ['required', 'exists:cinemas,id'],
            'name' => ['required', 'string', 'max:255'],
            'seat_rows' => ['required', 'integer', 'min:1', 'max:26'],
            'seat_columns' => ['required', 'integer', 'min:1', 'max:20'],
            'seat_total' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}
