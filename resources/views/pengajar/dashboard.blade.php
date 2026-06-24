@extends('layouts.pengajar')

@section('page_title', 'Dashboard Pengajar')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 flex flex-col sm:flex-row items-center justify-between relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Selamat Datang, Pengajar!</h1>
            <p class="text-gray-500 mt-2 text-lg">Pantau jadwal dan kelola peserta kelas Anda melalui panel ini.</p>
        </div>
        <div class="mt-6 sm:mt-0">
            <div class="p-4 bg-blue-50 text-blue-800 rounded-lg flex items-center space-x-3 border border-blue-100">
                <svg class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-blue-600">Total Kelas Saya</h3>
                    <span class="text-2xl font-bold">{{ $totalKelas }} Kelas Aktif</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection