@extends('layouts.admin')

@section('page_title', 'Kelola Data Peserta')

@section('content')
<div class="space-y-6 mx-auto">
    
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
        <div>
            <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Data Peserta / Siswa</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola akun, profil siswa, dan status pendaftaran kelas.</p>
        </div>
    </div>

    <!-- Data List/Table Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mt-8 w-full overflow-hidden">
        @if($pendaftarans->isEmpty())
            <div class="p-8 text-center">
                <p class="text-gray-500">Belum ada akun peserta yang terdaftar di kelas.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <!-- Added whitespace-nowrap to avoid squishing 10 columns -->
                <table class="w-full text-sm text-left text-gray-600 whitespace-nowrap">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                        <tr>
                            <!-- Data Diri dari Tabel Users -->
                            <th scope="col" class="px-6 py-4 font-semibold">Nama Peserta</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Email</th>
                            <th scope="col" class="px-6 py-4 font-semibold">No. HP</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Tgl Lahir</th>
                            <th scope="col" class="px-6 py-4 font-semibold">Gender</th>
                            
                            <!-- Data Transaksi dari Tabel Pendaftarans & Kelas -->
                            <th scope="col" class="px-6 py-4 font-semibold border-l border-gray-200 bg-gray-100/50">Program Kursus</th>
                            <th scope="col" class="px-6 py-4 font-semibold bg-gray-100/50">Jadwal</th>
                            <th scope="col" class="px-6 py-4 font-semibold bg-gray-100/50 text-center">Bukti TF</th>
                            <th scope="col" class="px-6 py-4 font-semibold bg-gray-100/50">Status</th>
                            
                            <th scope="col" class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pendaftarans as $daftar)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <!-- User Profiles -->
                            <td class="px-6 py-4 border-l-4 border-blue-500 font-bold text-gray-900">
                                {{ $daftar->user->name }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $daftar->user->email }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $daftar->user->no_hp ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $daftar->user->tanggal_lahir ? date('d/m/Y', strtotime($daftar->user->tanggal_lahir)) : '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-700">
                                {{ $daftar->user->gender ?? '-' }}
                            </td>

                            <!-- Pendaftaran & Pembayaran Data -->
                            <td class="px-6 py-4 font-medium text-gray-800 border-l border-gray-100 bg-gray-50/30">
                                {{ $daftar->kelas->programKursus->nama_program ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-700 bg-gray-50/30 text-xs">
                                {{ $daftar->kelas->jadwal ?? '-' }}
                            </td>
                            <td class="px-6 py-4 bg-gray-50/30 text-center">
                                @if($daftar->pembayaran && $daftar->pembayaran->bukti_transfer)
                                    <a href="{{ asset('storage/' . $daftar->pembayaran->bukti_transfer) }}" target="_blank" class="text-blue-600 font-medium hover:underline flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 bg-gray-50/30">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $daftar->status == 'Aktif' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $daftar->status }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right space-x-2 flex justify-end">
                                <a href="{{ route('peserta.edit', $daftar->id) }}" class="inline-block px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors border border-blue-100">Edit / Verifikasi</a>
                                <form action="{{ route('peserta.destroy', $daftar->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus permanen pendaftaran peserta ini?')" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition-colors border border-red-100">Delete</button>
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
