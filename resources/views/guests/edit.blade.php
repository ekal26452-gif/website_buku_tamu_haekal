@extends('layouts.app')

@section('title', 'Ubah Tamu')

@section('content')
    <div class="mx-auto w-full max-w-2xl space-y-6 px-4 py-10 sm:px-6">
        <div class="space-y-1">
            <p class="text-xs font-medium uppercase tracking-widest text-muted-foreground">Administrasi</p>
            <h1 class="text-2xl font-semibold tracking-tight">Ubah data tamu</h1>
            <p class="text-sm text-muted-foreground">Perbarui detail kunjungan {{ $guest->name }}.</p>
        </div>

        <x-guest-form :action="route('guests.update', $guest)" :guest="$guest" method="PUT" label="Simpan perubahan" />
    </div>
@endsection
