@extends('layouts.cinema')

@section('content')
    <section class="panel-dark mb-6">
        <div class="flex flex-wrap items-end gap-3">
            <div class="min-w-56 flex-1">
                <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Cari Film</label>
                <form action="{{ route('movies.index') }}" method="GET" class="flex gap-2">
                    <input id="search" type="text" name="search" value="{{ request('search') }}" class="input-dark" placeholder="Judul, genre, sinopsis...">
                    <button class="btn-primary">Cari</button>
                </form>
            </div>
            <form action="{{ route('movies.index') }}" method="GET" class="flex flex-wrap gap-3">
                <div>
                    <label for="genre" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Genre</label>
                    <select id="genre" name="genre" class="select-dark">
                        <option value="">Semua</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre }}" @selected(request('genre') === $genre)>{{ $genre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Status</label>
                    <select id="status" name="status" class="select-dark">
                        <option value="">Semua</option>
                        <option value="now_showing" @selected(request('status') === 'now_showing')>Now Showing</option>
                        <option value="upcoming" @selected(request('status') === 'upcoming')>Upcoming</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="btn-outline">Filter</button>
                </div>
            </form>
        </div>
    </section>

    <section>
        <div class="movie-grid">
            @forelse($movies as $movie)
                <article class="panel-dark">
                    <a href="{{ route('movies.show', $movie) }}" class="poster block h-80">
                        @if($movie->poster)
                            <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                        @else
                            <div class="poster-fallback">{{ $movie->title }}</div>
                        @endif
                    </a>
                    <div class="mt-4">
                        <p class="tag {{ $movie->status === 'now_showing' ? 'tag-success' : '' }}">
                            {{ $movie->status === 'now_showing' ? 'Now Showing' : 'Upcoming' }}
                        </p>
                        <h2 class="mt-2 text-lg font-semibold text-zinc-100">{{ $movie->title }}</h2>
                        <p class="text-sm text-zinc-400">{{ $movie->genre }} · {{ $movie->duration }} menit · {{ $movie->age_rating }}</p>
                        <p class="mt-3 text-sm text-zinc-300">{{ \Illuminate\Support\Str::limit($movie->synopsis, 110) }}</p>
                        <a href="{{ route('movies.show', $movie) }}" class="btn-ghost mt-4">Lihat Detail</a>
                    </div>
                </article>
            @empty
                <p class="text-zinc-400">Film tidak ditemukan.</p>
            @endforelse
        </div>
    </section>

    <div class="mt-6">
        {{ $movies->links() }}
    </div>
@endsection
