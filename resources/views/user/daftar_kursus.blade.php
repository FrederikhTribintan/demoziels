@extends('layouts.user')

@section('page_title', 'Daftar Kursus')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="mb-4">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Katalog Kelas & Jadwal</h2>
        <p class="text-gray-500 mt-1">Silakan pilih kelas sesuai program dan jadwal yang cocok untuk Anda.</p>
    </div>

    <!-- Scrollable container matching wireframe horizontal layout -->
    <div class="bg-gray-50 rounded-xl overflow-x-auto pb-4">
        <div class="flex space-x-6 min-w-max">
            
            @forelse($kelasList as $kelas)
            <div class="bg-white border-2 border-gray-800 rounded-xl w-64 flex flex-col overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <!-- Top Header -->
                <div class="text-center pt-8 pb-4 border-b border-gray-100 px-2 leading-tight min-h-[5rem] flex flex-col items-center justify-center">
                    <h3 class="text-lg font-bold text-gray-900 uppercase tracking-widest">{{ $kelas->nama_kelas }}</h3>
                    <p class="text-xs text-blue-600 font-semibold mt-1">{{ $kelas->programKursus->nama_program ?? 'Program Dihapus' }}</p>
                </div>
                
                <!-- Body -->
                <div class="p-6 flex-1 flex flex-col text-sm text-gray-800">
                    <p class="mb-4 text-gray-600 font-medium whitespace-nowrap overflow-hidden text-ellipsis" title="{{ $kelas->pengajar->name ?? 'Belum Di-assign' }}">
                        Pengajar: <span class="text-gray-900">{{ $kelas->pengajar->name ?? '-' }}</span>
                    </p>

                    <p class="font-semibold mb-1">Jadwal Kursus</p>
                    <p class="text-gray-600 mb-6">{{ $kelas->jadwal }}</p>

                    <p class="font-bold text-gray-900 mt-auto">Harga: Rp. {{ number_format((float) preg_replace('/[^0-9]/', '', $kelas->programKursus->harga ?? '0'), 0, ',', '.') }}</p>
                </div>

                <!-- Footer Action -->
                <div class="p-6 pt-0 text-center flex justify-center">
                    <!-- Placeholder logic for Daftar -->
                    <form action="{{ route('user.daftar-kursus.simpan') }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
                        <button type="submit" class="border border-gray-800 rounded-full px-8 py-2 text-sm font-bold hover:bg-gray-100 transition-colors focus:ring-2 focus:ring-gray-300 focus:outline-none w-max mx-auto shadow-sm">
                            Daftar
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500 w-full bg-white rounded-xl border border-gray-200">
                Belum ada kelas yang tersedia saat ini.
            </div>
            @endforelse

        </div>
    </div>

</div>
@endsection
