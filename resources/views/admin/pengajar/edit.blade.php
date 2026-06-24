@extends('layouts.admin')

@section('page_title', 'Edit Akun Pengajar')

@section('content')
<div class="max-w-xl mx-auto border border-gray-100 bg-white rounded-xl shadow-sm overflow-hidden mt-6 relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">Edit Akun Pengajar</h3>
        <span class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">ID: {{ $pengajar->id }}</span>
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

    <form action="{{ route('admin.pengajar.update', $pengajar->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <!-- Field: Nama -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $pengajar->name) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $pengajar->email) }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Password -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin mengubah password" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
            <p class="mt-1 text-xs text-gray-500">Isi hanya jika Anda ingin mereset password pengguna ini.</p>
        </div>

        <!-- Field: No HP -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $pengajar->no_hp) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Bidang Keahlian -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bidang Keahlian</label>
            <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $pengajar->bidang_keahlian) }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors">
        </div>

        <!-- Field: Sertifikat Kompetensi -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sertifikat Kompetensi (PDF)</label>
            <input type="file" name="sertifikat_kompetensi" accept=".pdf" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 sm:text-sm text-gray-900 bg-gray-50 focus:bg-white transition-colors file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            @if($pengajar->sertifikat_kompetensi)
                <p class="mt-2 text-sm text-gray-600">File saat ini: <a href="{{ asset('storage/' . $pengajar->sertifikat_kompetensi) }}" target="_blank" class="text-blue-600 hover:underline">Lihat Sertifikat</a></p>
            @endif
        </div>

        <!-- Actions -->
        <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-start space-x-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white hover:bg-blue-700 transition-colors focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.pengajar.index') }}" class="px-6 py-2.5 bg-white border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                Cancel
            </a>
        </div>
        
    </form>
</div>
@endsection
