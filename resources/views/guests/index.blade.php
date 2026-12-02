@extends('layouts.app')

@section('title', 'Data Tamu')

@section('content')
    <div class="mx-auto w-full max-w-6xl space-y-6 px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Administrasi</p>
                <h1 class="text-2xl font-semibold tracking-tight">Data Tamu</h1>
                <p class="text-sm text-muted-foreground">Cari, filter, dan kelola seluruh kunjungan.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('guests.report', $filters) }}" class="rounded-md border border-input bg-card px-3 py-2 text-sm transition-colors hover:bg-secondary">Laporan cetak</a>
                <a href="{{ route('guests.export', $filters) }}" class="rounded-md border border-input bg-card px-3 py-2 text-sm transition-colors hover:bg-secondary">Ekspor CSV</a>
                <a href="{{ route('guests.create') }}" class="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Tambah tamu</a>
            </div>
        </div>

        <form method="GET" action="{{ route('guests.index') }}" class="grid gap-4 rounded-xl border border-border bg-card p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
            <div class="space-y-2 lg:col-span-2">
                <label for="search" class="block text-xs font-medium text-muted-foreground">Cari nama atau instansi</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Kata kunci" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring">
            </div>
            <div class="space-y-2">
                <label for="status" class="block text-xs font-medium text-muted-foreground">Status</label>
                <select id="status" name="status" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring">
                    <option value="">Semua status</option>
                    <option value="{{ App\Models\Guest::STATUS_CHECKED_IN }}" @selected($filters['status'] === App\Models\Guest::STATUS_CHECKED_IN)>Berkunjung</option>
                    <option value="{{ App\Models\Guest::STATUS_CHECKED_OUT }}" @selected($filters['status'] === App\Models\Guest::STATUS_CHECKED_OUT)>Selesai</option>
                </select>
            </div>
            <div class="space-y-2">
                <label for="date_from" class="block text-xs font-medium text-muted-foreground">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring">
            </div>
            <div class="space-y-2">
                <label for="date_to" class="block text-xs font-medium text-muted-foreground">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring">
            </div>
            <div class="flex items-end gap-2 lg:col-span-5">
                <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Terapkan filter</button>
                <a href="{{ route('guests.index') }}" class="rounded-md px-3 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Reset</a>
                <p class="ml-auto text-xs text-muted-foreground">Menampilkan {{ $guests->total() }} data</p>
            </div>
        </form>

        <div class="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Nama</th>
                            <th class="px-4 py-3 font-medium">Instansi</th>
                            <th class="px-4 py-3 font-medium">Keperluan</th>
                            <th class="px-4 py-3 font-medium">Check-in</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($guests as $guest)
                            <tr class="align-top transition-colors hover:bg-muted/30">
                                <td class="px-4 py-3">
                                    <p class="font-medium">{{ $guest->name }}</p>
                                    @if ($guest->phone)
                                        <p class="text-xs text-muted-foreground">{{ $guest->phone }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $guest->organization ?? '—' }}</td>
                                <td class="max-w-xs px-4 py-3 text-muted-foreground">{{ $guest->purpose }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-muted-foreground">{{ $guest->check_in_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$guest->status" /></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @if ($guest->status === App\Models\Guest::STATUS_CHECKED_IN)
                                            <form method="POST" action="{{ route('guests.check-out', $guest) }}">
                                                @csrf
                                                <button type="submit" class="rounded-md border border-input px-2.5 py-1.5 text-xs transition-colors hover:bg-secondary">Check-out</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('guests.show', $guest) }}" class="rounded-md px-2.5 py-1.5 text-xs text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Lihat</a>
                                        <a href="{{ route('guests.edit', $guest) }}" class="rounded-md px-2.5 py-1.5 text-xs text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Ubah</a>
                                        <form method="POST" action="{{ route('guests.destroy', $guest) }}" onsubmit="return confirm('Hapus data tamu ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md px-2.5 py-1.5 text-xs text-destructive transition-colors hover:bg-destructive/10">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-sm text-muted-foreground">Tidak ada data yang cocok dengan filter ini.</td>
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
