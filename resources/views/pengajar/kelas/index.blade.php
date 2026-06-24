@extends('layouts.pengajar')

@section('page_title', 'Kelas Saya')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Daftar Kelas Saya</h2>
                <p class="text-sm text-gray-500 mt-1">Berikut adalah daftar kelas dan jadwal yang sedang Anda ampu saat ini.</p>
            </div>
        </div>
    </div>

    <!-- Data List/Table Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>

        @if(empty($kelasList))
            <div class="p-8 text-center mt-2">
                <p class="text-gray-500">Anda belum memiliki jadwal kelas.</p>
            </div>
        @else
            <div class="overflow-x-auto mt-2">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold w-24">ID Kelas</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Nama Kelas / Program</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Jadwal Aktif</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-center">Jumlah Peserta</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-right w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kelasList as $kelas)
                        <tr class="hover:bg-gray-50/50 transition-colors cursor-pointer" onclick="window.location='{{ route('pengajar.kelas.show', $kelas->id) }}'">
                            <td class="px-6 py-4 font-medium text-gray-900 border-l-4 border-transparent hover:border-blue-500">{{ $kelas->id }}</td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-900">
                                    {{ $kelas->nama_kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-blue-700 font-medium bg-blue-50 px-3 py-1 rounded-full border border-blue-100 flex items-center w-max">
                                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $kelas->jadwal }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-gray-900 font-semibold">{{ $kelas->peserta_count }}</span>
                                <span class="text-gray-500 text-xs ml-1">Orang</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('pengajar.kelas.show', $kelas->id) }}" class="inline-block px-4 py-2 text-xs font-medium text-white bg-gray-800 hover:bg-gray-900 rounded-lg shadow-sm transition-colors border border-gray-700 focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
                                    Detail / Peserta
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Menampilkan {{ count($kelasList) }} jadwal kelas Anda</span>
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
