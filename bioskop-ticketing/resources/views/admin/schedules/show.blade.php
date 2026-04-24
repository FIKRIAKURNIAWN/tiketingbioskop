@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-3xl font-semibold text-zinc-100">Detail Jadwal</h1><div class="mt-4 space-y-2 text-sm text-zinc-300"><p>Film: {{ $schedule->movie->title }}</p><p>Bioskop: {{ $schedule->studio->cinema->name }}</p><p>Studio: {{ $schedule->studio->name }}</p><p>Tanggal: {{ $schedule->show_date->format('d M Y') }}</p><p>Jam: {{ $schedule->show_time->format('H:i') }}</p><p>Harga: Rp {{ number_format((float)$schedule->price,0,',','.') }}</p></div><div class="mt-5 flex gap-2"><a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn-outline">Edit</a><a href="{{ route('admin.schedules.index') }}" class="btn-ghost">Kembali</a></div></section>
@endsection
