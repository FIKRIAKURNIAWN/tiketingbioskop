@extends('layouts.cinema')
@section('content')
<section class="panel-dark max-w-3xl"><h1 class="text-2xl font-semibold text-zinc-100">Edit Promo</h1><form method="POST" action="{{ route('admin.promos.update', $promo) }}" class="mt-5 grid gap-4 md:grid-cols-2">@csrf @method('PUT')
<div><label class="mb-2 block text-xs text-zinc-400">Kode</label><input name="code" class="input-dark" value="{{ old('code', $promo->code) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Judul</label><input name="title" class="input-dark" value="{{ old('title', $promo->title) }}" required></div>
<div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Deskripsi</label><textarea name="description" class="textarea-dark">{{ old('description', $promo->description) }}</textarea></div>
<div><label class="mb-2 block text-xs text-zinc-400">Tipe</label><select name="type" class="select-dark"><option value="percent" @selected(old('type', $promo->type)==='percent')>percent</option><option value="fixed" @selected(old('type', $promo->type)==='fixed')>fixed</option></select></div>
<div><label class="mb-2 block text-xs text-zinc-400">Amount</label><input type="number" step="0.01" min="0.01" name="amount" class="input-dark" value="{{ old('amount', (float)$promo->amount) }}" required></div>
<div><label class="mb-2 block text-xs text-zinc-400">Max Discount</label><input type="number" step="0.01" min="0" name="max_discount" class="input-dark" value="{{ old('max_discount', $promo->max_discount) }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Min Purchase</label><input type="number" step="0.01" min="0" name="min_purchase" class="input-dark" value="{{ old('min_purchase', (float)$promo->min_purchase) }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Mulai</label><input type="datetime-local" name="starts_at" class="input-dark" value="{{ old('starts_at', optional($promo->starts_at)->format('Y-m-d\TH:i')) }}"></div>
<div><label class="mb-2 block text-xs text-zinc-400">Berakhir</label><input type="datetime-local" name="ends_at" class="input-dark" value="{{ old('ends_at', optional($promo->ends_at)->format('Y-m-d\TH:i')) }}"></div>
<label class="md:col-span-2 inline-flex items-center gap-2 text-sm text-zinc-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->is_active))> Aktif</label>
<div class="md:col-span-2 flex gap-2"><button class="btn-primary">Update</button><a href="{{ route('admin.promos.index') }}" class="btn-outline">Batal</a></div>
</form></section>
@endsection
