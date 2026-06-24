@extends('layouts.admin')

@section('page_title', 'Kelola Akun Pengajar')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Daftar Akun Pengajar</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola data login dan akses semua instruktur / pengajar.</p>
            </div>
        </div>
    </div>

    <!-- Data List/Table Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>

        @if($pengajars->isEmpty())
            <div class="p-8 text-center mt-2">
                <p class="text-gray-500">Belum ada data pengajar.</p>
            </div>
        @else
            <div class="overflow-x-auto mt-2">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-semibold w-24">ID</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Nama</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Email & No Hp</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Bidang Keahlian</th>
                            <th scope="col" class="px-6 py-4 font-semibold text-right w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pengajars as $pengajar)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $pengajar->id }}</td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-900 border-b border-transparent hover:border-gray-900 transition-colors cursor-pointer">
                                    {{ $pengajar->name }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900 border-b border-transparent">{{ $pengajar->email }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $pengajar->no_hp }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    {{ $pengajar->bidang_keahlian }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 flex justify-end">
                                <a href="{{ route('admin.pengajar.edit', $pengajar->id) }}" class="inline-block px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors border border-blue-100">
                                    Edit
                                </a>
                                <form action="{{ route('admin.pengajar.destroy', $pengajar->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus akun pengajar ini?')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors border border-red-100">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Placeholder -->
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>Menampilkan {{ $pengajars->count() }} data</span>
                </div>
            </div>
        @endif
    </div>

    <!-- Add Button aligned center -->
    <div class="flex justify-center mt-8 pb-10">
        <a href="{{ route('admin.pengajar.create') }}" class="bg-blue-600 text-white hover:bg-blue-700 transition duration-150 px-6 py-2.5 rounded-lg shadow-sm font-medium flex items-center space-x-2 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Pengajar</span>
        </a>
    </div>

</div>
@endsection
