@extends('layouts.admin')

@section('page_title', 'Tambah Akun Pengajar')

@section('content')
<div class="max-w-xl mx-auto border border-gray-100 bg-white rounded-xl shadow-sm overflow-hidden mt-6 relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
    <div class="px-6 py-5 border-b border-gray-100">
        <h3 class="text-xl font-bold text-gray-800">Tambah Akun Pengajar</h3>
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

    <form action="{{ route('admin.pengajar.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        
        <!-- Field: Nama -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama pengajar" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Password -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
            <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter.</p>
        </div>

        <!-- Field: No HP -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Bidang Keahlian -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Keahlian</label>
            <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Sertifikat Kompetensi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sertifikat Kompetensi (PDF)</label>
            <input type="file" name="sertifikat_kompetensi" accept=".pdf" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        </div>

        <!-- Actions -->
        <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-start space-x-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white hover:bg-blue-700 transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Tambah Data
            </button>
            <a href="{{ route('admin.pengajar.index') }}" class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                Cancel
            </a>
        </div>
        
    </form>
</div>
@endsection
