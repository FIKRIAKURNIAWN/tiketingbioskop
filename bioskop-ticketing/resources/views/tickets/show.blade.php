@extends('layouts.cinema')

@section('content')
    <section class="mx-auto max-w-3xl">
        <div class="panel-dark overflow-hidden">
            <div class="rounded-2xl border border-amber-400/30 bg-gradient-to-r from-zinc-900 via-zinc-950 to-zinc-900 p-6">
                <p class="text-xs uppercase tracking-widest text-amber-200">E-Ticket</p>
                <h1 class="mt-2 text-3xl font-semibold text-zinc-100">{{ $booking->schedule->movie->title }}</h1>
                <p class="mt-1 text-sm text-zinc-400">{{ $booking->booking_code }}</p>
            </div>

            <div class="grid gap-4 p-6 md:grid-cols-2">
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Tanggal & Jam</p>
                    <p class="mt-1 text-sm text-zinc-200">
                        {{ $booking->schedule->show_date->translatedFormat('l, d M Y') }} · {{ $booking->schedule->show_time->format('H:i') }}
                    </p>
                </div>
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Lokasi</p>
                    <p class="mt-1 text-sm text-zinc-200">
                        {{ $booking->schedule->studio->cinema->name }} - {{ $booking->schedule->studio->name }}
                    </p>
                </div>
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Kursi</p>
                    <p class="mt-1 text-sm text-zinc-200">{{ $booking->seats->pluck('seat_number')->join(', ') }}</p>
                </div>
                <div class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Total Bayar</p>
                    <p class="mt-1 text-sm font-semibold text-amber-300">Rp {{ number_format((float) $booking->total, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 border-t border-zinc-800 p-6">
                <a href="{{ route('bookings.ticket.pdf', $booking) }}" class="btn-primary">Download PDF</a>
                <a href="{{ route('orders.history') }}" class="btn-outline">Kembali ke Pesanan</a>
            </div>
        </div>
    </section>
@endsection
