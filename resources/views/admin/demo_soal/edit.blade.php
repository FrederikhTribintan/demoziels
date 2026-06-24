@extends('layouts.admin')

@section('page_title', 'Edit Soal Demo Kelas')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Edit Soal Kuis</h2>
            <p class="text-sm text-gray-500">Video Demo: {{ $demo->judul_demo }}</p>
        </div>
        <a href="{{ route('admin.demo.soal.index', $demo->id) }}" class="text-gray-500 hover:text-gray-700 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.demo.soal.update', [$demo->id, $soal->id]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                <div>
                    <label for="pertanyaan" class="block text-sm font-medium text-gray-700">Pertanyaan</label>
                    <textarea name="pertanyaan" id="pertanyaan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                    @error('pertanyaan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="opsi_a" class="block text-sm font-medium text-gray-700">Opsi A</label>
                        <input type="text" name="opsi_a" id="opsi_a" value="{{ old('opsi_a', $soal->opsi_a) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    </div>
                    <div>
                        <label for="opsi_b" class="block text-sm font-medium text-gray-700">Opsi B</label>
                        <input type="text" name="opsi_b" id="opsi_b" value="{{ old('opsi_b', $soal->opsi_b) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    </div>
                    <div>
                        <label for="opsi_c" class="block text-sm font-medium text-gray-700">Opsi C</label>
                        <input type="text" name="opsi_c" id="opsi_c" value="{{ old('opsi_c', $soal->opsi_c) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    </div>
                    <div>
                        <label for="opsi_d" class="block text-sm font-medium text-gray-700">Opsi D</label>
                        <input type="text" name="opsi_d" id="opsi_d" value="{{ old('opsi_d', $soal->opsi_d) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                    </div>
                </div>
                
                <div>
                    <label for="jawaban_benar" class="block text-sm font-bold text-gray-900 mt-4">Jawaban Benar</label>
                    <select name="jawaban_benar" id="jawaban_benar" class="mt-1 block w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                        <option value="A" {{ old('jawaban_benar', $soal->jawaban_benar) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('jawaban_benar', $soal->jawaban_benar) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('jawaban_benar', $soal->jawaban_benar) == 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('jawaban_benar', $soal->jawaban_benar) == 'D' ? 'selected' : '' }}>D</option>
                    </select>
                    @error('jawaban_benar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-6 text-sm font-bold text-white shadow-sm hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
