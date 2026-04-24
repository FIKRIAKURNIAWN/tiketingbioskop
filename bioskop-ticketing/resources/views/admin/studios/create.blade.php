@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-2xl font-semibold text-zinc-100">Tambah Studio</h1><form method="POST" action="{{ route('admin.studios.store') }}" class="mt-5 grid gap-4 md:grid-cols-2">@csrf
<div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Bioskop</label><select name="cinema_id" class="select-dark" required>@foreach($cinemas as $cinema)<option value="{{ $cinema->id }}" @selected(old('cinema_id')==$cinema->id)>{{ $cinema->name }}</option>@endforeach</select></div>
<div><label class="mb-2 block text-xs text-zinc-400">Nama Studio</label><input name="name" class="input-dark" value="{{ old('name') }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Jumlah Baris</label><input type="number" min="1" max="26" name="seat_rows" class="input-dark" value="{{ old('seat_rows', 6) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Jumlah Kolom</label><input type="number" min="1" max="20" name="seat_columns" class="input-dark" value="{{ old('seat_columns', 8) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Kapasitas (opsional)</label><input type="number" min="1" name="seat_total" class="input-dark" value="{{ old('seat_total') }}"></div>
<div class="md:col-span-2 flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('admin.studios.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
