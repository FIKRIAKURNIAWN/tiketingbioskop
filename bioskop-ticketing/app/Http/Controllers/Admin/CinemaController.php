<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $cinemas = Cinema::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->withCount('studios')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.cinemas.index', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.cinemas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validatedPayload($request);
        $payload['slug'] = $this->uniqueSlug($payload['name']);

        Cinema::create($payload);

        return redirect()->route('admin.cinemas.index')->with('success', 'Bioskop berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema): View
    {
        $cinema->load('studios');

        return view('admin.cinemas.show', compact('cinema'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cinema $cinema): View
    {
        return view('admin.cinemas.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cinema $cinema): RedirectResponse
    {
        $payload = $this->validatedPayload($request);
        $payload['slug'] = $this->uniqueSlug($payload['name'], $cinema->id);

        $cinema->update($payload);

        return redirect()->route('admin.cinemas.index')->with('success', 'Bioskop berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cinema $cinema): RedirectResponse
    {
        $cinema->delete();

        return redirect()->route('admin.cinemas.index')->with('success', 'Bioskop berhasil dihapus.');
    }

    private function validatedPayload(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'map_url' => ['nullable', 'url'],
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Cinema::query()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
