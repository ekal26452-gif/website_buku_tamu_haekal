@extends('layouts.app')

@section('title', 'Detail Tamu')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6 px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Detail kunjungan</p>
                <h1 class="text-2xl font-semibold tracking-tight">{{ $guest->name }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('guests.edit', $guest) }}" class="rounded-md border border-input bg-card px-3 py-2 text-sm transition-colors hover:bg-secondary">Ubah data</a>
                <a href="{{ route('guests.index') }}" class="rounded-md px-3 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Kembali</a>
            </div>
        </div>

        <section class="space-y-5 rounded-xl border border-border bg-card p-6 shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-border pb-5">
                <h2 class="text-base font-semibold">Informasi tamu</h2>
                <x-status-badge :status="$guest->status" />
            </div>

            <dl class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Nama</dt>
                    <dd class="text-sm font-medium">{{ $guest->name }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Instansi</dt>
                    <dd class="text-sm">{{ $guest->organization ?? '—' }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Telepon</dt>
                    <dd class="text-sm">{{ $guest->phone ?? '—' }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Ditemui oleh</dt>
                    <dd class="text-sm">{{ $guest->host_name ?? '—' }}</dd>
                </div>
                <div class="space-y-1 sm:col-span-2">
                    <dt class="text-xs text-muted-foreground">Keperluan kunjungan</dt>
                    <dd class="whitespace-pre-line text-sm">{{ $guest->purpose }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Check-in</dt>
                    <dd class="text-sm">{{ $guest->check_in_at->format('d M Y, H:i') }}</dd>
                </div>
                <div class="space-y-1">
                    <dt class="text-xs text-muted-foreground">Check-out</dt>
                    <dd class="text-sm">{{ $guest->check_out_at?->format('d M Y, H:i') ?? '—' }}</dd>
                </div>
            </dl>

            @if ($guest->status === App\Models\Guest::STATUS_CHECKED_IN)
                <div class="flex flex-wrap items-center gap-4 border-t border-border pt-5">
                    <form method="POST" action="{{ route('guests.check-out', $guest) }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Check-out sekarang</button>
                    </form>
                    <p class="text-xs text-muted-foreground">Waktu check-out akan dicatat otomatis.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
