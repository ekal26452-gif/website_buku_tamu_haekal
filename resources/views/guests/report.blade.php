@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@section('content')
    <div class="mx-auto w-full max-w-6xl space-y-6 px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4 print:hidden">
            <div class="space-y-1">
                <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Laporan</p>
                <h1 class="text-2xl font-semibold tracking-tight">Laporan Kunjungan</h1>
                <p class="text-sm text-muted-foreground">Data sesuai filter yang diterapkan pada halaman daftar tamu.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="rounded-md bg-primary px-3 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Cetak</button>
                <a href="{{ route('guests.index') }}" class="rounded-md border border-input bg-card px-3 py-2 text-sm transition-colors hover:bg-secondary">Kembali</a>
            </div>
        </div>

        <div class="space-y-1 border-b border-border pb-5 print:mt-0">
            <h2 class="text-xl font-semibold tracking-tight">Buku Tamu Sekolah</h2>
            <p class="text-sm text-muted-foreground">Laporan kunjungan · Dicetak {{ now()->format('d M Y, H:i') }}</p>
            <p class="text-sm text-muted-foreground">
                Filter:
                @if ($filters['search'] !== '')
                    kata kunci “{{ $filters['search'] }}”,
                @endif
                @if ($filters['status'] !== '')
                    status {{ $filters['status'] === App\Models\Guest::STATUS_CHECKED_IN ? 'berkunjung' : 'selesai' }},
                @endif
                @if ($filters['date_from'] !== '')
                    dari {{ $filters['date_from'] }},
                @endif
                @if ($filters['date_to'] !== '')
                    sampai {{ $filters['date_to'] }},
                @endif
                {{ $guests->count() }} data ditemukan.
            </p>
        </div>

        <div class="overflow-hidden rounded-xl border border-border bg-card shadow-sm print:rounded-none print:border-0 print:shadow-none">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground print:bg-transparent">
                        <tr>
                            <th class="px-3 py-3 font-medium">No</th>
                            <th class="px-3 py-3 font-medium">Nama</th>
                            <th class="px-3 py-3 font-medium">Instansi</th>
                            <th class="px-3 py-3 font-medium">Keperluan</th>
                            <th class="px-3 py-3 font-medium">Ditemui Oleh</th>
                            <th class="whitespace-nowrap px-3 py-3 font-medium">Check-in</th>
                            <th class="whitespace-nowrap px-3 py-3 font-medium">Check-out</th>
                            <th class="px-3 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($guests as $guest)
                            <tr class="align-top">
                                <td class="px-3 py-2.5 text-muted-foreground">{{ $loop->iteration }}</td>
                                <td class="px-3 py-2.5">{{ $guest->name }}</td>
                                <td class="px-3 py-2.5">{{ $guest->organization ?? '—' }}</td>
                                <td class="max-w-xs px-3 py-2.5 text-muted-foreground">{{ $guest->purpose }}</td>
                                <td class="px-3 py-2.5">{{ $guest->host_name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-3 py-2.5">{{ $guest->check_in_at->format('d/m/Y H:i') }}</td>
                                <td class="whitespace-nowrap px-3 py-2.5">{{ $guest->check_out_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="px-3 py-2.5">{{ $guest->status === App\Models\Guest::STATUS_CHECKED_IN ? 'Berkunjung' : 'Selesai' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-12 text-center text-sm text-muted-foreground">Tidak ada data yang cocok dengan filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <style>
            @media print {
                body { background: #fff !important; }
                main > div { padding-top: 0 !important; padding-bottom: 0 !important; }
                @page { margin: 12mm; }
            }
        </style>
    </div>
@endsection
