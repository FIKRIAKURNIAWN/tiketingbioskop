@extends('layouts.cinema')

@section('content')
    <section class="panel-dark mb-6">
        <form action="{{ route('schedules.index') }}" method="GET" class="grid gap-3 md:grid-cols-4">
            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Film</label>
                <select name="movie" class="select-dark">
                    <option value="">Semua Film</option>
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}" @selected((string) request('movie') === (string) $movie->id)>{{ $movie->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="input-dark">
            </div>

            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wide text-zinc-400">Kota</label>
                <select name="city" class="select-dark">
                    <option value="">Semua Kota</option>
                    @foreach($cities as $city)
                        <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button class="btn-primary">Terapkan</button>
                <a href="{{ route('schedules.index') }}" class="btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <section class="space-y-3">
        @forelse($schedules as $schedule)
            <article class="panel-dark">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <p class="text-lg font-semibold text-zinc-100">{{ $schedule->movie->title }}</p>
                        <p class="text-sm text-zinc-400">
                            {{ $schedule->studio->cinema->name }} · {{ $schedule->studio->name }} · {{ $schedule->studio->cinema->city }}
                        </p>
                        <p class="mt-1 text-sm text-zinc-300">
                            {{ $schedule->show_date->translatedFormat('l, d M Y') }} · {{ $schedule->show_time->format('H:i') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-semibold text-amber-300">Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}</p>
                        @auth
                            <a href="{{ route('bookings.create', $schedule) }}" class="btn-primary mt-2">Pilih Kursi</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-outline mt-2">Login untuk Pesan</a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <p class="text-zinc-400">Jadwal tidak tersedia untuk filter saat ini.</p>
        @endforelse
    </section>

    <div class="mt-6">
        {{ $schedules->links() }}
    </div>
@endsection
