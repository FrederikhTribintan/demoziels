@extends('layouts.user')

@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Selamat Datang!</h1>
        <p class="text-gray-500 text-lg">Di portal siswa Ziels Bahasa. Semua informasi dan kursus Anda akan tampil di sini secara mandiri.</p>
    </div>
    <!-- Daftar Kelas Aktif -->
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Jadwal Kelas Aktif Anda</h2>
        
        @if($kelasAktif->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($kelasAktif as $pendaftaran)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col h-full transform transition duration-300 hover:scale-105 hover:shadow-md relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            Aktif
                        </span>
                    </div>
                    
                    <div class="mb-4 pr-10">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $pendaftaran->kelas->nama_kelas }}</h3>
                        <p class="text-blue-600 font-medium text-sm">{{ $pendaftaran->kelas->programKursus->nama_program ?? 'Program Reguler' }}</p>
                    </div>
                    
                    <div class="flex-grow space-y-4 mb-6 mt-2">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-blue-50 p-2 rounded-lg mt-0.5">
                                <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Jadwal</p>
                                <p class="text-sm font-semibold text-gray-900 leading-snug">{{ $pendaftaran->kelas->jadwal }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-indigo-50 p-2 rounded-lg mt-0.5">
                                <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-0.5">Pengajar</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $pendaftaran->kelas->pengajar->name ?? 'Belum ditentukan' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        @if(!empty($pendaftaran->kelas->pengajar->no_hp))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pendaftaran->kelas->pengajar->no_hp) }}" target="_blank" class="w-full flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-emerald-700 bg-emerald-50 hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984a9.964 9.964 0 001.333 4.976L1.87 22l5.163-1.353a9.982 9.982 0 004.978 1.335h.005c5.503 0 9.988-4.479 9.988-9.985A9.97 9.97 0 0012.012 2zM12.01 20.27h-.006a8.27 8.27 0 01-4.218-1.15l-.302-.178-3.136.822.836-3.056-.196-.31A8.257 8.257 0 013.682 11.98C3.684 7.425 7.4 3.711 11.956 3.711a8.232 8.232 0 015.836 2.417 8.243 8.243 0 012.415 5.845c0 4.56-3.722 8.28-8.281 8.29zM16.543 14.1l-2.261-.264c-.11-.013-.223.017-.308.083l-1.045 1.045c-1.359-.446-2.583-1.442-3.179-2.602l.865-1.096a.434.434 0 00.08-.344L10.33 8.7c-.035-.157-.17-.268-.33-.268H8.818c-.187 0-.34.152-.34.34 0 3.292 2.671 5.962 5.963 5.962.188 0 .34-.153.34-.34V12.87c0-.16-.111-.295-.268-.33z"/>
                            </svg>
                            Hubungi Pengajar
                        </a>
                        @else
                        <button disabled class="w-full flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-gray-500 bg-gray-100 cursor-not-allowed">
                            Kontak Belum Tersedia
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 rounded-xl p-8 text-center border border-dashed border-gray-200">
                <div class="inline-flex justify-center items-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada kelas aktif</h3>
                <p class="text-gray-500 mb-6 max-w-md mx-auto">Anda belum memiliki jadwal kelas yang aktif. Jika Anda sudah mendaftar dan membayar, mohon tunggu admin untuk memverifikasi pembayaran Anda.</p>
                <a href="{{ route('user.daftar-kursus') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Daftar Kelas Sekarang
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
