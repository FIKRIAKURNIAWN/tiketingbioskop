@extends('layouts.cinema')

@section('content')
    @php
        $snapToken = data_get($booking->payment_payload, 'snap_token');
        $isPaid = $booking->payment_status === 'paid';
    @endphp

    <section class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            <article class="panel-dark">
                <h1 class="text-2xl font-semibold text-zinc-100">Checkout Booking {{ $booking->booking_code }}</h1>
                <p class="mt-2 text-sm text-zinc-400">
                    {{ $booking->schedule->movie->title }} · {{ $booking->schedule->studio->cinema->name }} ({{ $booking->schedule->studio->name }})
                </p>
                <p class="text-sm text-zinc-300">
                    {{ $booking->schedule->show_date->translatedFormat('d M Y') }} · {{ $booking->schedule->show_time->format('H:i') }}
                </p>
                <p class="mt-3 text-sm text-zinc-300">
                    Kursi:
                    <span class="font-semibold text-zinc-100">{{ $booking->seats->pluck('seat_number')->join(', ') }}</span>
                </p>
                @if($booking->expires_at && ! $isPaid)
                    <p class="mt-3 text-sm text-amber-200">
                        Batas pembayaran: <span id="paymentDeadline" data-deadline="{{ $booking->expires_at->toIso8601String() }}">{{ $booking->expires_at->translatedFormat('d M Y H:i:s') }}</span>
                    </p>
                @endif
            </article>

            <article class="panel-dark">
                <h2 class="text-lg font-semibold text-zinc-100">Pakai Kode Promo</h2>
                <form action="{{ route('bookings.apply-promo', $booking) }}" method="POST" class="mt-3 flex flex-wrap gap-3">
                    @csrf
                    <input type="text" name="promo_code" class="input-dark max-w-xs" placeholder="Contoh: HEMAT20">
                    <button class="btn-outline">Terapkan</button>
                </form>

                @if($booking->promo)
                    <div class="mt-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-3 text-sm text-emerald-200">
                        Promo aktif: <span class="font-semibold">{{ $booking->promo->code }}</span> - {{ $booking->promo->title }}
                    </div>
                @endif

                @if($promos->isNotEmpty())
                    <div class="mt-4 grid gap-2">
                        @foreach($promos as $promo)
                            <div class="rounded-lg border border-zinc-800 bg-zinc-900/70 px-3 py-2 text-sm text-zinc-300">
                                <span class="font-semibold text-zinc-100">{{ $promo->code }}</span> · {{ $promo->title }}
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            @if(!$isPaid)
                <article class="panel-dark">
                    <h2 class="text-lg font-semibold text-zinc-100">Metode Pembayaran</h2>
                    <form action="{{ route('payments.pay', $booking) }}" method="POST" class="mt-4 grid gap-3 md:grid-cols-3">
                        @csrf
                        <label class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3 text-sm text-zinc-200">
                            <input type="radio" name="payment_method" value="qris" class="mr-2" checked>
                            QRIS
                        </label>
                        <label class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3 text-sm text-zinc-200">
                            <input type="radio" name="payment_method" value="ewallet" class="mr-2">
                            E-Wallet
                        </label>
                        <label class="rounded-xl border border-zinc-800 bg-zinc-900/70 p-3 text-sm text-zinc-200">
                            <input type="radio" name="payment_method" value="bank_transfer" class="mr-2">
                            Transfer Bank
                        </label>
                        <div class="md:col-span-3">
                            <button class="btn-primary">Generate Pembayaran</button>
                        </div>
                    </form>

                    @if($snapToken && $midtransClientKey)
                        <div class="mt-4 rounded-xl border border-cyan-400/30 bg-cyan-500/10 p-4">
                            <p class="text-sm text-cyan-200">Token Midtrans siap. Klik tombol berikut untuk lanjut ke popup pembayaran.</p>
                            <button id="payNowBtn" class="btn-primary mt-3">Bayar Sekarang</button>
                        </div>
                    @endif
                </article>
            @endif
        </div>

        <aside class="panel-dark h-fit">
            <h2 class="text-lg font-semibold text-zinc-100">Ringkasan Biaya</h2>
            <div class="mt-4 space-y-2 text-sm text-zinc-300">
                <p class="flex items-center justify-between"><span>Subtotal</span><span>Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</span></p>
                <p class="flex items-center justify-between"><span>Biaya admin</span><span>Rp {{ number_format((float) $booking->admin_fee, 0, ',', '.') }}</span></p>
                <p class="flex items-center justify-between"><span>Diskon</span><span>- Rp {{ number_format((float) $booking->discount, 0, ',', '.') }}</span></p>
                <p class="flex items-center justify-between border-t border-zinc-800 pt-3 text-base font-semibold text-zinc-100">
                    <span>Total</span>
                    <span>Rp {{ number_format((float) $booking->total, 0, ',', '.') }}</span>
                </p>
            </div>

            <div class="mt-4">
                <span class="tag {{ $isPaid ? 'tag-success' : ($booking->payment_status === 'expired' ? 'tag-danger' : 'tag-warning') }}">
                    Status: {{ strtoupper($booking->payment_status) }}
                </span>
            </div>

            @if($isPaid)
                <a href="{{ route('bookings.ticket', $booking) }}" class="btn-primary mt-5 w-full">Buka Tiket</a>
            @endif
        </aside>
    </section>
@endsection

@push('scripts')
    @if($snapToken && $midtransClientKey)
        <script src="{{ $midtransProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $midtransClientKey }}"></script>
        <script>
            const payNowBtn = document.getElementById('payNowBtn');
            if (payNowBtn && window.snap) {
                payNowBtn.addEventListener('click', function () {
                    window.snap.pay(@json($snapToken), {
                        onSuccess: function (result) {
                            submitFinish(result);
                        },
                        onPending: function (result) {
                            submitFinish(result);
                        },
                        onError: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: 'Pembayaran gagal diproses. Silakan ulangi.',
                                background: '#1a1d24',
                                color: '#f4f4f5',
                                confirmButtonColor: '#d4a017'
                            });
                        },
                        onClose: function () {
                            Swal.fire({
                                icon: 'info',
                                title: 'Belum Selesai',
                                text: 'Anda menutup popup sebelum pembayaran selesai.',
                                background: '#1a1d24',
                                color: '#f4f4f5',
                                confirmButtonColor: '#d4a017'
                            });
                        }
                    });
                });
            }

            function submitFinish(result) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = @json(route('payments.finish', $booking));

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = @json(csrf_token());
                form.appendChild(csrf);

                const payload = document.createElement('input');
                payload.type = 'hidden';
                payload.name = 'result';
                payload.value = JSON.stringify(result);
                form.appendChild(payload);

                document.body.appendChild(form);
                form.submit();
            }
        </script>
    @endif

    <script>
        const deadlineNode = document.getElementById('paymentDeadline');
        if (deadlineNode) {
            const deadline = new Date(deadlineNode.dataset.deadline).getTime();
            const timer = setInterval(() => {
                const now = Date.now();
                const diff = deadline - now;

                if (diff <= 0) {
                    clearInterval(timer);
                    deadlineNode.textContent = 'Waktu pembayaran habis. Refresh halaman.';
                    return;
                }

                const minutes = Math.floor(diff / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                deadlineNode.textContent = `${minutes}m ${seconds}s lagi`;
            }, 1000);
        }
    </script>
@endpush
