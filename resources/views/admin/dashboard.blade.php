@extends('layouts.admin')

@section('page_title', 'Dashboard Admin')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header -->
    <div>
        <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Dashboard Admin</h2>
        <p class="text-sm text-gray-500 mt-1">Selamat datang di panel administrasi Ziels Bahasa.</p>
    </div>

    <!-- Empty State / Placeholder -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 flex flex-col items-center justify-center min-h-[400px]">
        <div class="h-20 w-20 bg-blue-50 rounded-full flex items-center justify-center mb-4">
            <svg class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Data belum tersedia</h3>
        <p class="text-gray-500 text-sm text-center max-w-sm">
            Konten dashboard akan ditampilkan di sini. Halaman ini sudah menggunakan layout premium terbaru.
        </p>
    </div>
</div>
@endsection