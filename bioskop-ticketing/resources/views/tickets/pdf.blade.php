<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tiket {{ $booking->booking_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .ticket { border: 2px solid #111827; border-radius: 12px; padding: 20px; }
        .title { font-size: 20px; font-weight: 700; margin: 0 0 4px; }
        .code { color: #4b5563; margin: 0 0 16px; }
        .row { margin: 8px 0; }
        .label { display: inline-block; width: 120px; color: #6b7280; }
        .value { font-weight: 600; }
    </style>
</head>
<body>
    <div class="ticket">
        <p class="title">{{ $booking->schedule->movie->title }}</p>
        <p class="code">{{ $booking->booking_code }}</p>
        <p class="row"><span class="label">Pemesan</span><span class="value">{{ $booking->user->name }}</span></p>
        <p class="row"><span class="label">Bioskop</span><span class="value">{{ $booking->schedule->studio->cinema->name }} - {{ $booking->schedule->studio->name }}</span></p>
        <p class="row"><span class="label">Jadwal</span><span class="value">{{ $booking->schedule->show_date->format('d M Y') }} {{ $booking->schedule->show_time->format('H:i') }}</span></p>
        <p class="row"><span class="label">Kursi</span><span class="value">{{ $booking->seats->pluck('seat_number')->join(', ') }}</span></p>
        <p class="row"><span class="label">Total Bayar</span><span class="value">Rp {{ number_format((float) $booking->total, 0, ',', '.') }}</span></p>
        <p class="row"><span class="label">Status</span><span class="value">PAID</span></p>
    </div>
</body>
</html>
