@extends('layouts.admin')

@section('page_title', 'Tambah Kursus')

@section('content')
<div class="max-w-xl mx-auto border border-gray-100 bg-white rounded-xl shadow-sm overflow-hidden mt-6 relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-xl font-bold text-gray-800">Tambah Program Kursus</h3>
        <p class="text-sm text-gray-500 mt-1">Isi formulir berikut untuk menambahkan paket/program bahasa yang baru.</p>
    </div>
    
    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="mx-6 mt-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kursus.store') }}" method="POST" class="p-6 space-y-6">
        @csrf
        
        <!-- Field: Nama Program -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Program</label>
            <input type="text" name="nama_program" value="{{ old('nama_program') }}" placeholder="Misal: Jerman A1" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Harga -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Program (Rp)</label>
            <input type="text" name="harga" value="{{ old('harga') }}" placeholder="1.500.000" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
            <p class="mt-1 text-xs text-gray-500">Format bebas, boleh dengan angka maupun teks (misal. "Rp 1.500.000").</p>
        </div>

        <!-- Field: Deskripsi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="4" placeholder="Jelaskan mengenai program kursus ini..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">{{ old('deskripsi') }}</textarea>
        </div>

        <!-- Actions -->
        <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-start space-x-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white hover:bg-blue-700 transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Tambah Kursus
            </button>
            <a href="{{ route('kursus.index') }}" class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                Cancel
            </a>
        </div>
        
    </form>
</div>
@endsection
