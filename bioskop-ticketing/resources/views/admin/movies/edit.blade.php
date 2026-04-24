@extends('layouts.cinema')

@section('content')
    <section class="panel-dark max-w-4xl">
        <h1 class="text-2xl font-semibold text-zinc-100">Edit Film</h1>
        <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data" class="mt-5 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')
            <div><label class="mb-2 block text-xs text-zinc-400">Judul</label><input name="title" value="{{ old('title', $movie->title) }}" class="input-dark" required></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Genre</label><input name="genre" value="{{ old('genre', $movie->genre) }}" class="input-dark" required></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Durasi (menit)</label><input type="number" min="1" name="duration" value="{{ old('duration', $movie->duration) }}" class="input-dark" required></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Rating Usia</label><input name="age_rating" value="{{ old('age_rating', $movie->age_rating) }}" class="input-dark" required></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Status</label><select name="status" class="select-dark"><option value="now_showing" @selected(old('status', $movie->status)==='now_showing')>now_showing</option><option value="upcoming" @selected(old('status', $movie->status)==='upcoming')>upcoming</option></select></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Tanggal Rilis</label><input type="date" name="release_date" value="{{ old('release_date', optional($movie->release_date)->format('Y-m-d')) }}" class="input-dark"></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Sutradara</label><input name="director" value="{{ old('director', $movie->director) }}" class="input-dark"></div>
            <div><label class="mb-2 block text-xs text-zinc-400">Cast</label><input name="cast" value="{{ old('cast', $movie->cast) }}" class="input-dark"></div>
            <div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Trailer URL</label><input type="url" name="trailer_url" value="{{ old('trailer_url', $movie->trailer_url) }}" class="input-dark"></div>
            <div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Poster Baru (opsional)</label><input type="file" name="poster" accept="image/*" class="input-dark"></div>
            <div class="md:col-span-2"><label class="mb-2 block text-xs text-zinc-400">Sinopsis</label><textarea name="synopsis" class="textarea-dark" required>{{ old('synopsis', $movie->synopsis) }}</textarea></div>
            <label class="md:col-span-2 inline-flex items-center gap-2 text-sm text-zinc-300"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $movie->is_active))> Aktif</label>
            <div class="md:col-span-2 flex gap-2"><button class="btn-primary">Update</button><a href="{{ route('admin.movies.index') }}" class="btn-outline">Batal</a></div>
        </form>
    </section>
@endsection
