<x-mail::message>
# Pembayaran Berhasil

Halo {{ $booking->user->name }},

Booking tiket kamu sudah berhasil diproses.

- Kode Booking: {{ $booking->booking_code }}
- Film: {{ $booking->schedule->movie->title }}
- Studio: {{ $booking->schedule->studio->name }} - {{ $booking->schedule->studio->cinema->name }}
- Jadwal: {{ $booking->schedule->show_date->format('d M Y') }} {{ $booking->schedule->show_time->format('H:i') }}
- Kursi: {{ $booking->seats->pluck('seat_number')->implode(', ') }}

<x-mail::button :url="route('bookings.ticket', $booking)">
Lihat Tiket Digital
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
