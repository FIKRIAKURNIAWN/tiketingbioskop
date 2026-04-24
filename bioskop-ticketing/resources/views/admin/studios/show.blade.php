@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-3xl font-semibold text-zinc-100">{{ $studio->name }}</h1><p class="text-zinc-400">{{ $studio->cinema->name }}</p><div class="mt-5 grid gap-3 text-sm text-zinc-300"><p>Kapasitas: {{ $studio->seat_total }}</p><p>Layout: {{ $studio->seat_rows }} baris x {{ $studio->seat_columns }} kolom</p></div><div class="mt-5 flex gap-2"><a href="{{ route('admin.studios.edit', $studio) }}" class="btn-outline">Edit</a><a href="{{ route('admin.studios.index') }}" class="btn-ghost">Kembali</a></div></section>
@endsection
