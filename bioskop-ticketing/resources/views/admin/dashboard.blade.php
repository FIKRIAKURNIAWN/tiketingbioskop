@extends('layouts.cinema')

@section('content')
    <section class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-semibold text-zinc-100">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-zinc-400">Ringkasan performa transaksi dan operasional bioskop.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.movies.index') }}" class="btn-outline">Kelola Film</a>
            <a href="{{ route('admin.schedules.index') }}" class="btn-outline">Kelola Jadwal</a>
            <a href="{{ route('admin.bookings.index') }}" class="btn-primary">Kelola Booking</a>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <article class="stat-card">
            <p class="text-xs uppercase tracking-wide text-zinc-500">Total Transaksi</p>
            <p class="mt-2 text-3xl font-semibold text-zinc-100">{{ number_format($totalTransactions) }}</p>
        </article>
        <article class="stat-card">
            <p class="text-xs uppercase tracking-wide text-zinc-500">Pengguna Aktif</p>
            <p class="mt-2 text-3xl font-semibold text-zinc-100">{{ number_format($totalUsers) }}</p>
        </article>
        <article class="stat-card">
            <p class="text-xs uppercase tracking-wide text-zinc-500">Film Tayang</p>
            <p class="mt-2 text-3xl font-semibold text-zinc-100">{{ number_format($activeMovies) }}</p>
        </article>
        <article class="stat-card">
            <p class="text-xs uppercase tracking-wide text-zinc-500">Revenue Hari Ini</p>
            <p class="mt-2 text-3xl font-semibold text-amber-300">Rp {{ number_format((float) $todayRevenue, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="panel-dark mt-6">
        <h2 class="mb-4 text-xl font-semibold text-zinc-100">Grafik Penjualan 7 Hari</h2>
        <canvas id="salesChart" height="110"></canvas>
    </section>
@endsection

@push('scripts')
    <script>
        const salesData = @json($salesChart);
        const labels = salesData.map((item) => item.label);
        const totals = salesData.map((item) => item.total);

        const ctx = document.getElementById('salesChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Penjualan',
                        data: totals,
                        fill: true,
                        borderWidth: 2,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.15)',
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#fcd34d'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: '#e4e4e7' } }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#a1a1aa' },
                            grid: { color: 'rgba(63, 63, 70, 0.35)' }
                        },
                        y: {
                            ticks: {
                                color: '#a1a1aa',
                                callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                            },
                            grid: { color: 'rgba(63, 63, 70, 0.35)' }
                        }
                    }
                }
            });
        }
    </script>
@endpush
