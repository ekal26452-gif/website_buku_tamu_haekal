@extends('layouts.app')

@section('title', 'Check-out Tamu')

@section('content')
    <div class="mx-auto w-full max-w-6xl space-y-6 px-4 py-10 sm:px-6">
        <div class="space-y-1">
            <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Kunjungan berlangsung</p>
            <h1 class="text-2xl font-semibold tracking-tight">Check-out Tamu</h1>
            <p class="text-sm text-muted-foreground">Satu klik untuk mencatat tamu yang selesai berkunjung.</p>
        </div>

        <form method="GET" action="{{ route('guests.check-out.index') }}" class="flex flex-wrap items-end gap-3 rounded-xl border border-border bg-card p-5 shadow-sm">
            <div class="w-full flex-1 space-y-2 sm:max-w-sm">
                <label for="search" class="block text-xs font-medium text-muted-foreground">Cari nama atau instansi</label>
                <input id="search" name="search" type="search" value="{{ request()->string('search')->toString() }}" placeholder="Kata kunci" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring">
            </div>
            <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Cari</button>
            <a href="{{ route('guests.check-out.index') }}" class="rounded-md px-3 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Reset</a>
        </form>

        <div class="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Instansi</th>
                            <th class="px-4 py-3 font-medium">Ditemui oleh</th>
                            <th class="px-4 py-3 font-medium">Check-in</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($guests as $guest)
                            <tr class="align-top transition-colors hover:bg-muted/30">
                                <td class="px-4 py-3 font-medium">{{ $guest->name }}</td>
                                <td class="px-4 py-3">{{ $guest->organization ?? '—' }}</td>
                                <td class="px-4 py-3 text-muted-foreground">{{ $guest->host_name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-muted-foreground">{{ $guest->check_in_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('guests.show', $guest) }}" class="rounded-md px-2.5 py-1.5 text-xs text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Lihat</a>
                                        <form method="POST" action="{{ route('guests.check-out', $guest) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground transition-opacity hover:opacity-90">Check-out</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-sm text-muted-foreground">Tidak ada tamu yang sedang berkunjung.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($guests->hasPages())
                <div class="border-t border-border px-4 py-3">{{ $guests->links() }}</div>
            @endif
        </div>
    </div>
@endsection
