@extends('layouts.app')

@section('title', 'Check-in Tamu')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-8 px-4 py-12 sm:px-6">
        <div class="space-y-2">
            <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Buku tamu sekolah</p>
            <h1 class="text-3xl font-semibold tracking-tight">Selamat datang</h1>
            <p class="text-sm text-muted-foreground">Silakan isi data kunjungan Anda dengan lengkap. Proses ini hanya membutuhkan beberapa detik.</p>
        </div>

        <form method="POST" action="{{ route('check-in.store') }}" class="space-y-5 rounded-xl border border-border bg-card p-6 shadow-sm">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium">Nama lengkap <span class="text-destructive">*</span></label>
                    <input id="name" name="name" type="text" required maxlength="255" autocomplete="name" value="{{ old('name') }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nama Anda">
                    @error('name')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="organization" class="block text-sm font-medium">Instansi <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
                    <input id="organization" name="organization" type="text" maxlength="255" value="{{ old('organization') }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Sekolah / instansi">
                    @error('organization')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="phone" class="block text-sm font-medium">Telepon <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
                    <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone') }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nomor telepon">
                    @error('phone')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="host_name" class="block text-sm font-medium">Ditemui oleh <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
                    <input id="host_name" name="host_name" type="text" maxlength="255" value="{{ old('host_name') }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nama guru / staf">
                    @error('host_name')
                        <p class="text-xs text-destructive">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="purpose" class="block text-sm font-medium">Keperluan kunjungan <span class="text-destructive">*</span></label>
                <textarea id="purpose" name="purpose" rows="4" required maxlength="1000" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Contoh: mengambil rapor, konsultasi, atau mengantar dokumen">{{ old('purpose') }}</textarea>
                @error('purpose')
                    <p class="text-xs text-destructive">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-4 border-t border-border pt-5">
                <button type="submit" class="rounded-md bg-primary px-5 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">Check-in sekarang</button>
                <p class="text-xs text-muted-foreground">Check-out akan dilakukan oleh petugas saat kunjungan selesai.</p>
            </div>
        </form>
    </div>
@endsection
