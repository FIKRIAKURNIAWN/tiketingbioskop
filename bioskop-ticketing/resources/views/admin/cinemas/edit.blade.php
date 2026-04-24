@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl">
<h1 class="text-2xl font-semibold text-zinc-100">Edit Bioskop</h1>
<form method="POST" action="{{ route('admin.cinemas.update', $cinema) }}" class="mt-5 grid gap-4">@csrf @method('PUT')
<div><label class="mb-2 block text-xs text-zinc-400">Nama</label><input name="name" class="input-dark" value="{{ old('name', $cinema->name) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Kota</label><input name="city" class="input-dark" value="{{ old('city', $cinema->city) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Alamat</label><input name="address" class="input-dark" value="{{ old('address', $cinema->address) }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Map URL</label><input type="url" name="map_url" class="input-dark" value="{{ old('map_url', $cinema->map_url) }}"></div>
<div class="flex gap-2"><button class="btn-primary">Update</button><a href="{{ route('admin.cinemas.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
