@props([
    'action',
    'guest' => null,
    'label' => 'Simpan',
    'method' => 'POST',
])

<form method="POST" action="{{ $action }}" class="space-y-5 rounded-xl border border-border bg-card p-6 shadow-sm">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="space-y-2">
            <label for="name" class="block text-sm font-medium">Nama tamu <span class="text-destructive">*</span></label>
            <input id="name" name="name" type="text" required maxlength="255" autocomplete="name" value="{{ old('name', $guest?->name) }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nama lengkap">
            @error('name')
                <p class="text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="organization" class="block text-sm font-medium">Instansi <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
            <input id="organization" name="organization" type="text" maxlength="255" value="{{ old('organization', $guest?->organization) }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Sekolah / instansi">
            @error('organization')
                <p class="text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="phone" class="block text-sm font-medium">Telepon <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
            <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $guest?->phone) }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nomor telepon">
            @error('phone')
                <p class="text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="host_name" class="block text-sm font-medium">Ditemui oleh <span class="text-xs font-normal text-muted-foreground">(opsional)</span></label>
            <input id="host_name" name="host_name" type="text" maxlength="255" value="{{ old('host_name', $guest?->host_name) }}" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Nama guru / staf">
            @error('host_name')
                <p class="text-xs text-destructive">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="space-y-2">
        <label for="purpose" class="block text-sm font-medium">Keperluan kunjungan <span class="text-destructive">*</span></label>
        <textarea id="purpose" name="purpose" rows="3" required maxlength="1000" class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none placeholder:text-muted-foreground focus:ring-2 focus:ring-ring" placeholder="Tuliskan keperluan kunjungan">{{ old('purpose', $guest?->purpose) }}</textarea>
        @error('purpose')
            <p class="text-xs text-destructive">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3 border-t border-border pt-5">
        <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-opacity hover:opacity-90">{{ $label }}</button>
        <a href="{{ route('guests.index') }}" class="rounded-md px-4 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">Batal</a>
        <p class="w-full text-xs text-muted-foreground sm:w-auto">Waktu check-in dan status kunjungan diatur otomatis oleh sistem.</p>
    </div>
</form>
