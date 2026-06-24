@extends('layouts.admin')

@section('page_title', 'Tambah Kelas Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 border-b border-gray-200 pb-2">Buat Kelas Baru</h2>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded text-sm list-disc list-inside">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kelas (Contoh: "Toefl Intensif Batch 1")</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mata Kursus / Program</label>
                        <select name="program_kursus_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- Pilih Program Kursus --</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}" {{ old('program_kursus_id') == $program->id ? 'selected' : '' }}>
                                    {{ $program->nama_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Assign Pengajar</label>
                        <select name="pengajar_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- Pilih Pengajar --</option>
                            @foreach($pengajars as $pengajar)
                                <option value="{{ $pengajar->id }}" {{ old('pengajar_id') == $pengajar->id ? 'selected' : '' }}>
                                    {{ $pengajar->name }} ({{ $pengajar->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal (Contoh: "Selasa & Kamis 19:00 - 20:30")</label>
                        <input type="text" name="jadwal" value="{{ old('jadwal') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas Maksimal (Siswa)</label>
                        <input type="number" name="kapasitas" value="{{ old('kapasitas', 20) }}" min="1" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-10">
                <a href="{{ route('kelas.index') }}" class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition">
                    SImpan Kelas Baru
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
