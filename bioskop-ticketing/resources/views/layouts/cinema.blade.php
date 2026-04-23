<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Bioskop Ticketing') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')
    </head>
    <body class="cinema-body text-zinc-100 antialiased">
        <div class="cinema-noise"></div>

        <div class="relative z-10 min-h-screen flex flex-col">
            <header class="border-b border-zinc-800/90 backdrop-blur-md bg-zinc-950/70 sticky top-0 z-40">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between gap-4">
                        <a href="{{ route('home') }}" class="brand-title tracking-wider text-amber-300 text-3xl">StarCine</a>

                        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-zinc-300">
                            <a href="{{ route('home') }}" class="hover:text-amber-300 transition">Home</a>
                            <a href="{{ route('movies.index') }}" class="hover:text-amber-300 transition">Film</a>
                            <a href="{{ route('schedules.index') }}" class="hover:text-amber-300 transition">Jadwal</a>
                            @auth
                                <a href="{{ route('orders.history') }}" class="hover:text-amber-300 transition">Pesanan</a>
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-300 transition">Admin</a>
                                @endif
                            @endauth
                        </nav>

                        <div class="flex items-center gap-3 text-sm">
                            @auth
                                <div class="hidden sm:block text-zinc-400">{{ auth()->user()->name }}</div>
                                <a href="{{ route('profile.edit') }}" class="btn-outline">Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn-danger">Logout</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn-outline">Login</a>
                                <a href="{{ route('register') }}" class="btn-primary">Register</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 py-8">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @if(session('success'))
                        <div class="mb-4 hidden" data-alert-type="success" data-alert-message="{{ session('success') }}"></div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 hidden" data-alert-type="error" data-alert-message="{{ session('error') }}"></div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                            <ul class="space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-zinc-800 bg-zinc-950/80 py-6 text-center text-xs text-zinc-500">
                <p>StarCine Ticketing Platform - {{ now()->year }}</p>
            </footer>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.querySelectorAll('[data-alert-type]').forEach(function (node) {
                Swal.fire({
                    icon: node.dataset.alertType,
                    title: node.dataset.alertType === 'success' ? 'Berhasil' : 'Oops',
                    text: node.dataset.alertMessage,
                    background: '#1a1d24',
                    color: '#f4f4f5',
                    confirmButtonColor: '#d4a017',
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>
