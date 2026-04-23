@extends('layouts.cinema')

@section('content')
    <section class="panel-dark mb-8 overflow-hidden">
        <div class="grid gap-8 lg:grid-cols-[1.2fr_1fr]">
            <div>
                <p class="tag tag-warning mb-3">Bioskop Online Modern</p>
                <h1 class="hero-title text-5xl text-zinc-100 sm:text-6xl">Nonton Lebih Cepat, Tanpa Antre</h1>
                <p class="mt-4 max-w-2xl text-zinc-300">
                    Pilih film favorit, tentukan kursi terbaik, checkout instan, dan simpan tiket digital langsung di akun Anda.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('movies.index') }}" class="btn-primary">Lihat Film</a>
                    <a href="{{ route('schedules.index') }}" class="btn-outline">Cari Jadwal</a>
                </div>
            </div>

            <div class="panel-dark bg-zinc-950/70">
                <h2 class="mb-4 text-lg font-semibold text-zinc-100">Jadwal Terdekat</h2>
                <div class="space-y-3">
                    @forelse($nearestSchedules as $schedule)
                        <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3">
                            <p class="text-sm font-semibold text-zinc-100">{{ $schedule->movie->title }}</p>
                            <p class="text-xs text-zinc-400">
                                {{ $schedule->studio->cinema->name }} · {{ $schedule->studio->cinema->city }} ·
                                {{ $schedule->show_date->translatedFormat('d M Y') }} {{ $schedule->show_time->format('H:i') }}
                            </p>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="text-sm font-semibold text-amber-300">Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}</span>
                                @auth
                                    <a href="{{ route('bookings.create', $schedule) }}" class="btn-ghost">Pesan</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-ghost">Login untuk pesan</a>
                                @endauth
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-400">Belum ada jadwal aktif.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="mb-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-zinc-100">Now Showing</h2>
            <a href="{{ route('movies.index', ['status' => 'now_showing']) }}" class="btn-ghost">Semua Film</a>
        </div>
        <div class="movie-grid">
            @forelse($nowShowing as $movie)
                <article class="panel-dark">
                    <a href="{{ route('movies.show', $movie) }}" class="poster block h-72">
                        @if($movie->poster)
                            <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                        @else
                            <div class="poster-fallback">{{ $movie->title }}</div>
                        @endif
                    </a>
                    <div class="mt-4">
                        <p class="tag tag-success mb-2">Now Showing</p>
                        <h3 class="text-lg font-semibold text-zinc-100">{{ $movie->title }}</h3>
                        <p class="text-sm text-zinc-400">{{ $movie->genre }} · {{ $movie->duration }} menit · {{ $movie->age_rating }}</p>
                    </div>
                </article>
            @empty
                <p class="text-zinc-400">Belum ada film tayang.</p>
            @endforelse
        </div>
    </section>

    <section class="mb-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-zinc-100">Coming Soon</h2>
            <a href="{{ route('movies.index', ['status' => 'upcoming']) }}" class="btn-ghost">Semua Film</a>
        </div>
        <div class="movie-grid">
            @forelse($upcoming as $movie)
                <article class="panel-dark">
                    <a href="{{ route('movies.show', $movie) }}" class="poster block h-72">
                        @if($movie->poster)
                            <img src="{{ asset('storage/'.$movie->poster) }}" alt="{{ $movie->title }}">
                        @else
                            <div class="poster-fallback">{{ $movie->title }}</div>
                        @endif
                    </a>
                    <div class="mt-4">
                        <p class="tag">Upcoming</p>
                        <h3 class="mt-2 text-lg font-semibold text-zinc-100">{{ $movie->title }}</h3>
                        <p class="text-sm text-zinc-400">
                            Rilis {{ optional($movie->release_date)->translatedFormat('d M Y') ?? '-' }}
                        </p>
                    </div>
                </article>
            @empty
                <p class="text-zinc-400">Belum ada film mendatang.</p>
            @endforelse
        </div>
    </section>

    <section class="panel-dark">
        <h2 class="mb-4 text-2xl font-semibold text-zinc-100">Promo Aktif</h2>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse($promos as $promo)
                <article class="rounded-2xl border border-amber-400/20 bg-amber-500/5 p-4">
                    <p class="text-xs font-semibold tracking-wide text-amber-200">{{ $promo->code }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-zinc-100">{{ $promo->title }}</h3>
                    <p class="mt-2 text-sm text-zinc-300">{{ $promo->description ?: 'Promo spesial untuk transaksi tiket bioskop.' }}</p>
                    <p class="mt-3 text-xs text-zinc-400">
                        Min. pembelian Rp {{ number_format((float) $promo->min_purchase, 0, ',', '.') }}
                    </p>
                </article>
            @empty
                <p class="text-zinc-400">Belum ada promo aktif.</p>
            @endforelse
        </div>
    </section>
@endsection
