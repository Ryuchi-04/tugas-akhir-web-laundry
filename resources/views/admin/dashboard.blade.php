@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('main')
    <div class="card card-washify p-4">
        <h1 class="h4 mb-2">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-muted mb-0">
            Autentikasi admin berhasil dan Anda berada di dalam layout aplikasi. Menu yang bertanda
            <span class="badge text-bg-secondary">Segera</span> akan aktif seiring tahap pengembangan.
            Dashboard lengkap (statistik, grafik, transaksi terbaru) dibangun pada Tahap 7.
        </p>
    </div>
@endsection
