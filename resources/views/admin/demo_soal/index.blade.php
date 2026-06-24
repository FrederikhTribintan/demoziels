@extends('layouts.admin')

@section('page_title', 'Kelola Soal Demo Kelas')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Soal Kuis: {{ $demo->judul_demo }}</h2>
            <p class="text-sm text-gray-500 mt-1">
                <a href="{{ route('admin.demo.index') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Demo</a>
            </p>
        </div>
        <div>
            <a href="{{ route('admin.demo.soal.create', $demo->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Soal
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
        @if($soals->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500">Belum ada soal untuk demo ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold w-1/12">No</th>
                            <th scope="col" class="px-6 py-4 font-semibold w-5/12">Pertanyaan</th>
                            <th scope="col" class="px-6 py-4 font-semibold w-1/12 text-center">Jawaban Valid</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-right w-2/12">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($soals as $index => $soal)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-gray-900">
                                <strong>{{ $soal->pertanyaan }}</strong>
                                <ul class="mt-2 text-xs text-gray-500 space-y-1">
                                    <li class="{{ $soal->jawaban_benar == 'A' ? 'text-green-600 font-bold' : '' }}">A. {{ $soal->opsi_a }}</li>
                                    <li class="{{ $soal->jawaban_benar == 'B' ? 'text-green-600 font-bold' : '' }}">B. {{ $soal->opsi_b }}</li>
                                    <li class="{{ $soal->jawaban_benar == 'C' ? 'text-green-600 font-bold' : '' }}">C. {{ $soal->opsi_c }}</li>
                                    <li class="{{ $soal->jawaban_benar == 'D' ? 'text-green-600 font-bold' : '' }}">D. {{ $soal->opsi_d }}</li>
                                </ul>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full font-bold">{{ $soal->jawaban_benar }}</span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 flex justify-end items-center h-full">
                                <a href="{{ route('admin.demo.soal.edit', [$demo->id, $soal->id]) }}" class="inline-block px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors border border-blue-100">Edit</a>
                                <form action="{{ route('admin.demo.soal.destroy', [$demo->id, $soal->id]) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus soal ini?')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors border border-red-100">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
