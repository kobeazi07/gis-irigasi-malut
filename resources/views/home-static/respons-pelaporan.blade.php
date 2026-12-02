@extends('home-static.layout')

@section('title', 'Respons Pelaporan')
@section('description', 'Pratinjau halaman untuk melihat status dan tindak lanjut pelaporan irigasi.')

@section('content')
    <div class="static-form-shell py-8 lg:py-10">
        <a href="{{ route('landing.home-static') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-landing-accent hover:underline">
            <span aria-hidden="true" class="text-lg leading-none">←</span> Halaman utama
        </a>
        <h1 class="mt-4 font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-landing-heading">
            Respons Pelaporan
        </h1>
        <p class="mt-3 max-w-prose text-landing-copy text-landing-muted">Masukkan nomor pelaporan untuk melihat status dan tindak lanjut.</p>
        <p class="mt-2 text-sm font-semibold text-landing-accent">Pratinjau formulir. Pengecekan status belum tersedia.</p>

        <div class="static-panel mt-6 grid items-end gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">
            <label class="static-field">
                Nomor pelaporan
                <input type="text" disabled placeholder="Masukkan nomor pelaporan" class="static-field-control">
            </label>
            <button type="button" disabled class="static-button static-button-primary sm:min-w-40">
                Cek Status <span aria-hidden="true" class="text-lg leading-none">→</span>
            </button>
        </div>
    </div>
@endsection
