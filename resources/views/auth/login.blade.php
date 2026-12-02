@extends('layouts.app')

@section('title', 'Masuk Admin')

@section('content')
    <div class="mx-auto flex w-full max-w-md flex-col gap-8 px-4 py-16 sm:px-6">
        <div class="space-y-2 text-center">
            <h1 class="text-2xl font-semibold tracking-tight">Masuk sebagai admin</h1>
            <p class="text-sm text-muted-foreground">Kelola data tamu dan laporan kunjungan sekolah.</p>
        </div>

        @if ($status ?? null)
            <div class="rounded-lg border border-border bg-card px-4 py-3 text-sm" role="status">
                {{ $status }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5 rounded-xl border border-border bg-card p-6 shadow-sm">
            @csrf

            <div class="space-y-2">
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required autofocus autocomplete="username" value="{{ old('email') }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="admin@nama-sekolah.test">
                @error('email')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Masukkan password">
                @error('password')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-muted-foreground">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-input">
                Ingat saya
            </label>

            <button type="submit" class="w-full rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Masuk</button>
        </form>
    </div>
@endsection
