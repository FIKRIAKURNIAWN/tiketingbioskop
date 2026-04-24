@extends('layouts.cinema')

@section('content')
<section class="panel-dark mb-6 flex items-center justify-between"><div><h1 class="text-2xl font-semibold text-zinc-100">Manajemen Bioskop</h1></div><a href="{{ route('admin.cinemas.create') }}" class="btn-primary">Tambah Bioskop</a></section>
<section class="panel-dark mb-4"><form class="flex gap-2" method="GET" action="{{ route('admin.cinemas.index') }}"><input name="search" value="{{ request('search') }}" class="input-dark max-w-sm" placeholder="Cari bioskop/kota"><button class="btn-outline">Cari</button></form></section>
<section class="overflow-x-auto"><table class="table-dark min-w-full"><thead><tr><th>Nama</th><th>Kota</th><th>Studio</th><th class="text-right">Aksi</th></tr></thead><tbody>@forelse($cinemas as $cinema)<tr><td>{{ $cinema->name }}</td><td>{{ $cinema->city }}</td><td>{{ $cinema->studios_count }}</td><td><div class="flex justify-end gap-2"><a href="{{ route('admin.cinemas.show', $cinema) }}" class="btn-ghost">Detail</a><a href="{{ route('admin.cinemas.edit', $cinema) }}" class="btn-outline">Edit</a><form method="POST" action="{{ route('admin.cinemas.destroy', $cinema) }}" onsubmit="return confirm('Hapus bioskop ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td></tr>@empty<tr><td colspan="4" class="text-center text-zinc-400">Belum ada data.</td></tr>@endforelse</tbody></table></section>
<div class="mt-6">{{ $cinemas->links() }}</div>
@endsection
