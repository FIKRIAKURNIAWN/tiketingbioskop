@extends('layouts.cinema')

@section('content')
    <section class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="panel-dark">
            <h1 class="text-2xl font-semibold text-zinc-100">Pilih Kursi</h1>
            <p class="mt-1 text-sm text-zinc-400">
                {{ $schedule->movie->title }} · {{ $schedule->studio->cinema->name }} - {{ $schedule->studio->name }}
            </p>
            <p class="mt-1 text-sm text-zinc-300">
                {{ $schedule->show_date->translatedFormat('d M Y') }} · {{ $schedule->show_time->format('H:i') }} ·
                Rp {{ number_format((float) $schedule->price, 0, ',', '.') }}/kursi
            </p>

            <div class="seat-map mt-5">
                <div class="seat-screen">Screen</div>

                @foreach($seatMap as $row)
                    <div class="seat-row">
                        <span class="seat-label">{{ substr($row[0], 0, 1) }}</span>
                        @foreach($row as $seat)
                            <button
                                type="button"
                                class="seat-btn {{ in_array($seat, $occupiedSeats, true) ? 'taken' : '' }}"
                                data-seat="{{ $seat }}"
                                @disabled(in_array($seat, $occupiedSeats, true))
                            >
                                {{ $seat }}
                            </button>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <aside class="panel-dark">
            <h2 class="text-lg font-semibold text-zinc-100">Ringkasan Pesanan</h2>
            <p class="mt-2 text-sm text-zinc-400">Pilih maksimal 8 kursi.</p>

            <form action="{{ route('bookings.store', $schedule) }}" method="POST" id="bookingForm">
                @csrf
                <div id="selectedSeatsInput"></div>

                <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-zinc-500">Kursi dipilih</p>
                    <p id="selectedSeatsText" class="mt-1 text-sm text-zinc-200">Belum ada kursi dipilih</p>
                </div>

                <div class="mt-4 rounded-xl border border-zinc-800 bg-zinc-900/70 p-4">
                    <p class="flex items-center justify-between text-sm text-zinc-300">
                        <span>Jumlah kursi</span>
                        <span id="seatCount">0</span>
                    </p>
                    <p class="mt-2 flex items-center justify-between text-sm text-zinc-300">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp 0</span>
                    </p>
                    <p class="mt-2 flex items-center justify-between text-sm text-zinc-300">
                        <span>Biaya admin</span>
                        <span>Rp 4.000</span>
                    </p>
                    <p class="mt-3 flex items-center justify-between border-t border-zinc-800 pt-3 text-base font-semibold text-zinc-100">
                        <span>Estimasi total</span>
                        <span id="estimateTotal">Rp 4.000</span>
                    </p>
                </div>

                <button type="submit" class="btn-primary mt-5 w-full">Lanjut Checkout</button>
            </form>
        </aside>
    </section>
@endsection

@push('scripts')
    <script>
        const seatButtons = Array.from(document.querySelectorAll('.seat-btn:not(.taken)'));
        const selectedSeatsInput = document.getElementById('selectedSeatsInput');
        const selectedSeatsText = document.getElementById('selectedSeatsText');
        const seatCount = document.getElementById('seatCount');
        const subtotal = document.getElementById('subtotal');
        const estimateTotal = document.getElementById('estimateTotal');
        const seatPrice = {{ (float) $schedule->price }};
        const adminFee = 4000;
        const selected = new Set();

        const money = (value) => 'Rp ' + Math.round(value).toLocaleString('id-ID');

        function renderState() {
            const seats = Array.from(selected).sort();
            selectedSeatsInput.innerHTML = seats.map((seat) => `<input type="hidden" name="seats[]" value="${seat}">`).join('');
            selectedSeatsText.textContent = seats.length ? seats.join(', ') : 'Belum ada kursi dipilih';
            seatCount.textContent = seats.length;

            const calcSubtotal = seats.length * seatPrice;
            subtotal.textContent = money(calcSubtotal);
            estimateTotal.textContent = money(calcSubtotal + adminFee);
        }

        seatButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const seat = button.dataset.seat;

                if (selected.has(seat)) {
                    selected.delete(seat);
                    button.classList.remove('selected');
                } else {
                    if (selected.size >= 8) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Batas Kursi',
                            text: 'Maksimal 8 kursi per transaksi.',
                            background: '#1a1d24',
                            color: '#f4f4f5',
                            confirmButtonColor: '#d4a017'
                        });
                        return;
                    }

                    selected.add(seat);
                    button.classList.add('selected');
                }

                renderState();
            });
        });

        renderState();
    </script>
@endpush
