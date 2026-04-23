@extends('layouts.cinema')

@section('content')
    <section class="panel-dark mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-100">Manajemen Film</h1>
            <p class="text-sm text-zinc-400">Kelola daftar film yang tampil di aplikasi.</p>
        </div>
        <a href="{{ route('admin.movies.create') }}" class="btn-primary">Tambah Film</a>
    </section>

    <section class="panel-dark mb-4">
        <form action="{{ route('admin.movies.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="input-dark max-w-sm" placeholder="Cari judul/genre...">
            <button class="btn-outline">Cari</button>
        </form>
    </section>

    <section class="overflow-x-auto">
        <table class="table-dark min-w-full">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Genre</th>
                    <th>Status</th>
                    <th>Rilis</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movies as $movie)
                    <tr>
                        <td>
                            <p class="font-semibold text-zinc-100">{{ $movie->title }}</p>
                            <p class="text-xs text-zinc-500">{{ $movie->slug }}</p>
                        </td>
                        <td>{{ $movie->genre }}</td>
                        <td>
                            <span class="tag {{ $movie->status === 'now_showing' ? 'tag-success' : '' }}">{{ $movie->status }}</span>
                        </td>
                        <td>{{ optional($movie->release_date)->format('d M Y') ?: '-' }}</td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.movies.show', $movie) }}" class="btn-ghost">Detail</a>
                                <a href="{{ route('admin.movies.edit', $movie) }}" class="btn-outline">Edit</a>
                                <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Hapus film ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-zinc-400">Belum ada data film.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="mt-6">{{ $movies->links() }}</div>
@endsection
