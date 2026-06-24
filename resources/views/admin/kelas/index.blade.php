@extends('layouts.admin')

@section('page_title', 'Kelola Daftar Kelas')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Daftar Kelas</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola kelas, jadwal, dan assign pengajar.</p>
        </div>
        <div>
            <a href="{{ route('kelas.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Kelas
            </a>
        </div>
    </div>

    <!-- Data List/Table Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
        @if($kelasList->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500">Belum ada kelas yang dibuat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold">Nama Kelas</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Program Kursus</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Pengajar</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Jadwal</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-center">Kapasitas</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kelasList as $kelas)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900 border-l-4 border-blue-500">
                                {{ $kelas->nama_kelas }}
                            </td>
                            <td class="px-6 py-4 text-blue-700 font-medium">
                                {{ $kelas->programKursus->nama_program ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($kelas->pengajar)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        {{ $kelas->pengajar->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-red-500 font-medium">Belum Di-assign</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                {{ $kelas->jadwal }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{ $kelas->kapasitas }} Orang
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 flex justify-end">
                                <a href="{{ route('kelas.edit', $kelas->id) }}" class="inline-block px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors border border-blue-100">Edit</a>
                                <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus kelas ini? Pendaftaran yang terkait mungkin akan terpengaruh.')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors border border-red-100">Delete</button>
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
