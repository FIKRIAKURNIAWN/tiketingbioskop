@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl">
<h1 class="text-2xl font-semibold text-zinc-100">Tambah Bioskop</h1>
<form method="POST" action="{{ route('admin.cinemas.store') }}" class="mt-5 grid gap-4">@csrf
<div><label class="mb-2 block text-xs text-zinc-400">Nama</label><input name="name" class="input-dark" value="{{ old('name') }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Kota</label><input name="city" class="input-dark" value="{{ old('city') }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Alamat</label><input name="address" class="input-dark" value="{{ old('address') }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Map URL</label><input type="url" name="map_url" class="input-dark" value="{{ old('map_url') }}"></div>
<div class="flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('admin.cinemas.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
