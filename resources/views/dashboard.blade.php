@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mx-auto w-full max-w-6xl space-y-8 px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Ringkasan kunjungan</p>
                <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
                <p class="text-sm text-muted-foreground">Pantau tamu yang sedang berkunjung di sekolah.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('guests.index') }}" class="rounded-md border border-input bg-card px-3 py-2 text-sm transition-colors hover:bg-secondary">Data tamu</a>
                <a href="{{ route('guests.check-out.index') }}" class="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Check-out</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-border bg-card p-5 shadow-sm">
                <p class="text-sm text-muted-foreground">Tamu hari ini</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $todayGuests }}</p>
                <p class="mt-1 text-xs text-muted-foreground">Berdasarkan waktu check-in</p>
            </div>
            <div class="rounded-xl border border-border bg-card p-5 shadow-sm">
                <p class="text-sm text-muted-foreground">Sedang berkunjung</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $activeGuestsCount }}</p>
                <p class="mt-1 text-xs text-muted-foreground">Belum melakukan check-out</p>
            </div>
            <div class="rounded-xl border border-border bg-card p-5 shadow-sm">
                <p class="text-sm text-muted-foreground">Total kunjungan</p>
                <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $totalVisits }}</p>
                <p class="mt-1 text-xs text-muted-foreground">Seluruh data yang tersimpan</p>
            </div>
        </div>

        <section class="space-y-4 rounded-xl border border-border bg-card p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold">Tamu aktif terbaru</h2>
                    <p class="text-sm text-muted-foreground">Lima kunjungan terakhir yang belum selesai.</p>
                </div>
                <a href="{{ route('guests.check-out.index') }}" class="text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Lihat semua →</a>
            </div>

            @forelse ($activeGuests as $guest)
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-4">
                    <div class="space-y-1">
                        <p class="font-medium">{{ $guest->name }}</p>
                        <p class="text-xs text-muted-foreground">
                            {{ $guest->organization ?? 'Tanpa instansi' }}
                            · Check-in {{ $guest->check_in_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <x-status-badge :status="$guest->status" />
                        <form method="POST" action="{{ route('guests.check-out', $guest) }}">
                            @csrf
                            <button type="submit" class="rounded-md border border-input px-3 py-1.5 text-sm transition-colors hover:bg-secondary">Check-out</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="border-t border-border pt-4 text-sm text-muted-foreground">Tidak ada tamu yang sedang berkunjung.</p>
            @endforelse
        </section>

        <div class="flex flex-wrap gap-3 text-sm">
            <a href="{{ route('guests.export') }}" class="rounded-md border border-input bg-card px-3 py-2 transition-colors hover:bg-secondary">Unduh CSV</a>
            <a href="{{ route('guests.report') }}" class="rounded-md border border-input bg-card px-3 py-2 transition-colors hover:bg-secondary">Laporan cetak</a>
        </div>
    </div>
@endsection
