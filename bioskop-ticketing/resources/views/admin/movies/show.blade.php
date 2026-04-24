@extends('layouts.cinema')

@section('content')
    <section class="panel-dark max-w-4xl">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold text-zinc-100">{{ $movie->title }}</h1>
                <p class="mt-1 text-zinc-400">{{ $movie->genre }} · {{ $movie->duration }} menit · {{ $movie->age_rating }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.movies.edit', $movie) }}" class="btn-outline">Edit</a>
                <a href="{{ route('admin.movies.index') }}" class="btn-ghost">Kembali</a>
            </div>
        </div>
        <div class="mt-6 grid gap-5 md:grid-cols-[220px_1fr]">
            <div class="poster h-80">
                @if($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                @else
                    <div class="poster-fallback">No Poster</div>
                @endif
            </div>
            <div>
                <p class="mb-2 text-sm text-zinc-300">Status: <span class="tag">{{ $movie->status }}</span></p>
                <p class="mb-2 text-sm text-zinc-300">Rilis: {{ optional($movie->release_date)->format('d M Y') ?: '-' }}</p>
                <p class="mb-2 text-sm text-zinc-300">Sutradara: {{ $movie->director ?: '-' }}</p>
                <p class="mb-3 text-sm text-zinc-300">Cast: {{ $movie->cast ?: '-' }}</p>
                <p class="text-sm leading-relaxed text-zinc-200">{{ $movie->synopsis }}</p>
                @if($movie->trailer_url)
                    <a href="{{ $movie->trailer_url }}" target="_blank" rel="noreferrer" class="btn-outline mt-4">Buka Trailer</a>
                @endif
            </div>
        </div>
    </section>
@endsection
