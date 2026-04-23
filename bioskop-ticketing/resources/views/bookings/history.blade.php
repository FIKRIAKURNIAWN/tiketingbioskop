@extends('layouts.cinema')

@section('content')
    <section class="panel-dark mb-6">
        <h1 class="text-2xl font-semibold text-zinc-100">Riwayat Pesanan</h1>
        <form action="{{ route('orders.history') }}" method="GET" class="mt-4 flex flex-wrap gap-2">
            <button name="status" value="" class="btn-ghost {{ $status === '' ? 'border border-zinc-700 bg-zinc-800/70' : '' }}">Semua</button>
            <button name="status" value="active" class="btn-ghost {{ $status === 'active' ? 'border border-zinc-700 bg-zinc-800/70' : '' }}">Aktif</button>
            <button name="status" value="completed" class="btn-ghost {{ $status === 'completed' ? 'border border-zinc-700 bg-zinc-800/70' : '' }}">Selesai</button>
            <button name="status" value="refund" class="btn-ghost {{ $status === 'refund' ? 'border border-zinc-700 bg-zinc-800/70' : '' }}">Refund</button>
        </form>
    </section>

    <section class="space-y-3">
        @forelse($bookings as $booking)
            <article class="panel-dark">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-lg font-semibold text-zinc-100">{{ $booking->schedule->movie->title }}</p>
                        <p class="text-sm text-zinc-400">{{ $booking->booking_code }} · {{ $booking->created_at->translatedFormat('d M Y H:i') }}</p>
                        <p class="mt-2 text-sm text-zinc-300">
                            Kursi: {{ $booking->seats->pluck('seat_number')->join(', ') }} ·
                            {{ $booking->schedule->studio->cinema->name }}
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="tag {{ $booking->payment_status === 'paid' ? 'tag-success' : ($booking->payment_status === 'expired' ? 'tag-danger' : 'tag-warning') }}">
                            {{ strtoupper($booking->payment_status) }}
                        </span>
                        <p class="mt-2 text-base font-semibold text-amber-300">Rp {{ number_format((float) $booking->total, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('bookings.checkout', $booking) }}" class="btn-outline">Detail Checkout</a>
                    @if($booking->isPaid())
                        <a href="{{ route('bookings.ticket', $booking) }}" class="btn-primary">Lihat Tiket</a>
                    @endif
                </div>
            </article>
        @empty
            <p class="text-zinc-400">Belum ada transaksi.</p>
        @endforelse
    </section>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
@endsection
