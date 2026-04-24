@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-2xl font-semibold text-zinc-100">Tambah Promo</h1><form method="POST" action="{{ route('admin.promos.store') }}" class="mt-5 grid gap-4 md:grid-cols-2">@csrf
<div><label class="mb-2 block text-xs text-zinc-400">Kode</label><input name="code" class="input-dark" value="{{ old('code') }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Judul</label><input name="title" class="input-dark" value="{{ old('title') }}" required></div>
<div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Deskripsi</label><textarea name="description" class="textarea-dark">{{ old('description') }}</textarea></div>
<div><label class="mb-2 block text-xs text-zinc-400">Tipe</label><select name="type" class="select-dark"><option value="percent">percent</option><option value="fixed">fixed</option></select></div>
<div><label class="mb-2 block text-xs text-zinc-400">Amount</label><input type="number" step="0.01" min="0.01" name="amount" class="input-dark" value="{{ old('amount') }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Max Discount</label><input type="number" step="0.01" min="0" name="max_discount" class="input-dark" value="{{ old('max_discount') }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Min Purchase</label><input type="number" step="0.01" min="0" name="min_purchase" class="input-dark" value="{{ old('min_purchase', 0) }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Mulai</label><input type="datetime-local" name="starts_at" class="input-dark" value="{{ old('starts_at') }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Berakhir</label><input type="datetime-local" name="ends_at" class="input-dark" value="{{ old('ends_at') }}"></div>
<label class="md:col-span-2 inline-flex items-center gap-2 text-sm text-zinc-300"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
<div class="md:col-span-2 flex gap-2"><button class="btn-primary">Simpan</button><a href="{{ route('admin.promos.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
