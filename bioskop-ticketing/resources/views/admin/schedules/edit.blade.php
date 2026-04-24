@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-2xl font-semibold text-zinc-100">Edit Jadwal</h1><form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="mt-5 grid gap-4 md:grid-cols-2">@csrf @method('PUT')
<div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Film</label><select name="movie_id" class="select-dark" required>@foreach($movies as $movie)<option value="{{ $movie->id }}" @selected(old('movie_id', $schedule->movie_id)==$movie->id)>{{ $movie->title }}</option>@endforeach</select></div>
<div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Studio</label><select name="studio_id" class="select-dark" required>@foreach($studios as $studio)<option value="{{ $studio->id }}" @selected(old('studio_id', $schedule->studio_id)==$studio->id)>{{ $studio->cinema->name }} - {{ $studio->name }}</option>@endforeach</select></div>
<div><label class="mb-2 block text-xs text-zinc-400">Tanggal</label><input type="date" name="show_date" value="{{ old('show_date', $schedule->show_date->format('Y-m-d')) }}" class="input-dark" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Jam</label><input type="time" name="show_time" value="{{ old('show_time', $schedule->show_time->format('H:i')) }}" class="input-dark" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Harga</label><input type="number" min="1000" name="price" value="{{ old('price', (float)$schedule->price) }}" class="input-dark" required></div>
<div class="md:col-span-2 flex gap-2"><button class="btn-primary">Update</button><a href="{{ route('admin.schedules.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
