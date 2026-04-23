@extends('layouts.cinema')

@section('content')
    <section class="grid gap-6 lg:grid-cols-[320px_1fr]">
        <div class="panel-dark">
            <div class="poster h-[420px]">
                @if($movie->poster)
                    <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                @else
                    <div class="poster-fallback">{{ $movie->title }}</div>
                @endif
            </div>
        </div>

        <div class="panel-dark">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="tag {{ $movie->status === 'now_showing' ? 'tag-success' : '' }}">
                    {{ $movie->status === 'now_showing' ? 'Now Showing' : 'Upcoming' }}
                </span>
                <span class="tag">{{ $movie->genre }}</span>
                <span class="tag">{{ $movie->duration }} menit</span>
                <span class="tag">{{ $movie->age_rating }}</span>
            </div>

            <h1 class="text-4xl font-semibold text-zinc-100">{{ $movie->title }}</h1>
            <p class="mt-2 text-sm text-zinc-400">
                Rilis: {{ optional($movie->release_date)->translatedFormat('d M Y') ?? '-' }} · Sutradara: {{ $movie->director ?: '-' }}
            </p>
            <p class="mt-4 leading-relaxed text-zinc-300">{{ $movie->synopsis }}</p>

            @if($movie->cast)
                <p class="mt-4 text-sm text-zinc-300"><span class="font-semibold text-zinc-100">Cast:</span> {{ $movie->cast }}</p>
            @endif

            @if($movie->trailer_url)
                <a href="{{ $movie->trailer_url }}" target="_blank" rel="noreferrer" class="btn-outline mt-5">Tonton Trailer</a>
            @endif
        </div>
    </section>

    <section class="panel-dark mt-6">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-zinc-100">Jadwal Hari Ini</h2>
            <a href="{{ route('schedules.index', ['movie' => $movie->id]) }}" class="btn-ghost">Semua Jadwal</a>
        </div>

        @if($todaySchedules->isNotEmpty())
            <div class="grid gap-3 md:grid-cols-2">
                @foreach($todaySchedules as $schedule)
                    <article class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                        <p class="text-sm font-semibold text-zinc-100">
                            {{ $schedule->studio->cinema->name }} · {{ $schedule->studio->name }}
                        </p>
                        <p class="text-xs text-zinc-400">{{ $schedule->studio->cinema->city }} · {{ $schedule->show_time->format('H:i') }}</p>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="text-sm font-semibold text-amber-300">Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}</span>
                            @auth
                                <a href="{{ route('bookings.create', $schedule) }}" class="btn-primary">Pilih Kursi</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-outline">Login</a>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <p class="text-sm text-zinc-400">Belum ada jadwal untuk hari ini.</p>
        @endif
    </section>

    <section class="panel-dark mt-6">
        <h2 class="mb-3 text-xl font-semibold text-zinc-100">Tayang Di Kota</h2>
        <div class="flex flex-wrap gap-2">
            @forelse($cities as $city)
                <span class="tag">{{ $city }}</span>
            @empty
                <span class="text-sm text-zinc-400">Belum ada data kota.</span>
            @endforelse
        </div>
    </section>
@endsection
