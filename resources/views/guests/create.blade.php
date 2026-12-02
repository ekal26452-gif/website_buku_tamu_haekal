@extends('layouts.app')

@section('title', 'Tambah Tamu')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6 px-4 py-10 sm:px-6">
        <div class="space-y-1">
            <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Administrasi</p>
            <h1 class="text-2xl font-semibold tracking-tight">Tambah data tamu</h1>
            <p class="text-sm text-muted-foreground">Check-in akan dicatat otomatis saat data disimpan.</p>
        </div>

        <x-guest-form :action="route('guests.store')" label="Simpan tamu" />
    </div>
@endsection
