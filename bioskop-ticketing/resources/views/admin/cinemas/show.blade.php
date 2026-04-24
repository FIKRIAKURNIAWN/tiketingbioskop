@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl">
<div class="flex justify-between gap-3"><div><h1 class="text-3xl font-semibold text-zinc-100">{{ $cinema->name }}</h1><p class="text-zinc-400">{{ $cinema->city }}</p></div><a href="{{ route('admin.cinemas.edit', $cinema) }}" class="btn-outline">Edit</a></div>
<div class="mt-5 space-y-2 text-sm text-zinc-300"><p>Slug: {{ $cinema->slug }}</p><p>Alamat: {{ $cinema->address ?: '-' }}</p><p>Map: @if($cinema->map_url)<a class="text-amber-300" target="_blank" rel="noreferrer" href="{{ $cinema->map_url }}">Buka Lokasi</a>@else-@endif</p></div>
<div class="mt-5"><h2 class="mb-2 text-lg font-semibold text-zinc-100">Daftar Studio</h2><div class="flex flex-wrap gap-2">@forelse($cinema->studios as $studio)<span class="tag">{{ $studio->name }}</span>@empty<span class="text-zinc-500">Belum ada studio.</span>@endforelse</div></div>
</section>
@endsection
