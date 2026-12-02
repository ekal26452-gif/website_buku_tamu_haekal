<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Buku Tamu') · Buku Tamu Sekolah</title>

        @fonts
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-background text-foreground antialiased">
        <div class="flex min-h-screen flex-col">
            <header class="border-b border-border bg-card print:hidden">
                <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">
                    <a href="{{ route('check-in.create') }}" class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-lg bg-primary text-sm font-semibold text-primary-foreground">BT</span>
                        <span>
                            <span class="block text-sm font-semibold tracking-tight">Buku Tamu</span>
                            <span class="block text-xs text-muted-foreground">Sekolah</span>
                        </span>
                    </a>

                    <nav class="flex flex-wrap items-center gap-1 text-sm">
                        <a href="{{ route('check-in.create') }}" @class([
                            'rounded-md px-3 py-2 transition-colors',
                            'bg-secondary text-secondary-foreground' => request()->routeIs('home', 'check-in.create'),
                            'text-muted-foreground hover:bg-secondary hover:text-foreground' => ! request()->routeIs('home', 'check-in.create'),
                        ])>Check-in</a>

                        @auth
                            @if (auth()->user()?->role === 'admin')
                                <a href="{{ route('dashboard') }}" @class([
                                    'rounded-md px-3 py-2 transition-colors',
                                    'bg-secondary text-secondary-foreground' => request()->routeIs('dashboard'),
                                    'text-muted-foreground hover:bg-secondary hover:text-foreground' => ! request()->routeIs('dashboard'),
                                ])>Dashboard</a>
                                <a href="{{ route('guests.index') }}" @class([
                                    'rounded-md px-3 py-2 transition-colors',
                                    'bg-secondary text-secondary-foreground' => request()->routeIs('guests.index', 'guests.create', 'guests.edit', 'guests.show'),
                                    'text-muted-foreground hover:bg-secondary hover:text-foreground' => ! request()->routeIs('guests.index', 'guests.create', 'guests.edit', 'guests.show'),
                                ])>Data Tamu</a>
                                <a href="{{ route('guests.check-out.index') }}" @class([
                                    'rounded-md px-3 py-2 transition-colors',
                                    'bg-secondary text-secondary-foreground' => request()->routeIs('guests.check-out.index'),
                                    'text-muted-foreground hover:bg-secondary hover:text-foreground' => ! request()->routeIs('guests.check-out.index'),
                                ])>Check-out</a>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-md px-3 py-2 text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Keluar</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('admin.login') }}" @class([
                                'rounded-md px-3 py-2 transition-colors',
                                'bg-secondary text-secondary-foreground' => request()->routeIs('admin.login', 'login'),
                                'text-muted-foreground hover:bg-secondary hover:text-foreground' => ! request()->routeIs('admin.login', 'login'),
                            ])>Masuk Admin</a>
                        @endauth
                    </nav>
                </div>
            </header>

            <main class="flex-1">
                @if (session('success'))
                    <div class="mx-auto w-full max-w-6xl px-4 pt-6 sm:px-6">
                        <div class="rounded-lg border border-border bg-card px-4 py-3 text-sm" role="status">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-auto w-full max-w-6xl px-4 pt-6 sm:px-6">
                        <div class="rounded-lg border border-border bg-card px-4 py-3 text-sm text-destructive" role="alert">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-border py-6 text-center text-xs text-muted-foreground print:hidden">
                Buku Tamu Sekolah · Catatan kunjungan yang sederhana dan rapi.
            </footer>
        </div>
    </body>
</html>
