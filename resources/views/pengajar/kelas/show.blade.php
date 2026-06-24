@extends('layouts.pengajar')

@section('page_title', 'Detail Kelas & Peserta')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Go Back Action -->
    <div class="flex items-center mb-2">
        <a href="{{ route('pengajar.kelas.index') }}" class="text-gray-500 hover:text-blue-600 font-medium text-sm flex items-center transition-colors">
            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Kelas
        </a>
    </div>

    <!-- Kelas Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
        <div class="p-8">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">{{ $kelas->nama_kelas }}</h2>
                    <p class="text-gray-500 mt-2 max-w-2xl leading-relaxed text-sm">{{ $kelas->deskripsi }}</p>
                </div>
                
                <div class="mt-6 md:mt-0 bg-blue-50 rounded-xl p-4 border border-blue-100 flex items-center shadow-sm w-full md:w-auto">
                    <div class="bg-white p-2 rounded-lg shadow-sm border border-blue-100 mr-4">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-0.5">Jadwal Kelas</p>
                        <p class="text-sm font-semibold text-gray-900">{{ $kelas->jadwal }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Participants Table -->
    <div class="mt-8">
        <h3 class="text-lg font-bold text-gray-800 mb-4 px-1">Daftar Peserta Kelas ({{ count($pesertaList) }} Orang)</h3>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if(empty($pesertaList))
                <div class="p-8 text-center">
                    <p class="text-gray-500">Belum ada peserta yang tergabung di kelas ini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-semibold w-16">No</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Nama Peserta</th>
                                <th scope="col" class="px-6 py-4 font-semibold">Kontak (Email / No. HP)</th>
                                <th scope="col" class="px-6 py-4 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pesertaList as $index => $peserta)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold border border-blue-200">
                                            {{ substr($peserta->nama, 0, 1) }}
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-bold text-gray-900">{{ $peserta->nama }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900 font-medium">{{ $peserta->no_hp }}</div>
                                    <div class="text-gray-500 text-xs">{{ $peserta->email }}</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $peserta->no_hp) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-md transition-colors border border-emerald-200 focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                                        <svg class="h-3.5 w-3.5 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984a9.964 9.964 0 001.333 4.976L1.87 22l5.163-1.353a9.982 9.982 0 004.978 1.335h.005c5.503 0 9.988-4.479 9.988-9.985A9.97 9.97 0 0012.012 2zM12.01 20.27h-.006a8.27 8.27 0 01-4.218-1.15l-.302-.178-3.136.822.836-3.056-.196-.31A8.257 8.257 0 013.682 11.98C3.684 7.425 7.4 3.711 11.956 3.711a8.232 8.232 0 015.836 2.417 8.243 8.243 0 012.415 5.845c0 4.56-3.722 8.28-8.281 8.29zM16.543 14.1l-2.261-.264c-.11-.013-.223.017-.308.083l-1.045 1.045c-1.359-.446-2.583-1.442-3.179-2.602l.865-1.096a.434.434 0 00.08-.344L10.33 8.7c-.035-.157-.17-.268-.33-.268H8.818c-.187 0-.34.152-.34.34 0 3.292 2.671 5.962 5.963 5.962.188 0 .34-.153.34-.34V12.87c0-.16-.111-.295-.268-.33z"/>
                                        </svg>
                                        Hubungi WA
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
