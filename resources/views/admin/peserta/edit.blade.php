@extends('layouts.admin')

@section('page_title', 'Edit Data Peserta')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="mb-6 flex justify-between items-center border-b border-gray-200 pb-2">
        <h2 class="text-2xl font-bold text-gray-800">Edit Data Peserta</h2>
        <a href="{{ route('peserta.index') }}" class="text-sm text-blue-600 hover:underline">Kembali</a>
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
        <form action="{{ route('peserta.update', $pendaftaran->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Kiri: Data Profil User -->
                <div class="space-y-5">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Biodata Peserta</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap (1)</label>
                        <input type="text" name="name" value="{{ old('name', $pendaftaran->user->name) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email (2)</label>
                        <input type="email" name="email" value="{{ old('email', $pendaftaran->user->email) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Handphone (3)</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $pendaftaran->user->no_hp) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir (4)</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->user->tanggal_lahir ? explode(' ', $pendaftaran->user->tanggal_lahir)[0] : '') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gender (5)</label>
                        <select name="gender" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-Laki" {{ old('gender', $pendaftaran->user->gender) == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="Perempuan" {{ old('gender', $pendaftaran->user->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Kanan: Data Transaksi / Kelas -->
                <div class="space-y-5">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Informasi Kelas & Status</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Program Kursus (6)</label>
                        <input type="text" disabled value="{{ $pendaftaran->kelas->programKursus->nama_program ?? '-' }}" class="w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-gray-500 sm:text-sm cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Kelas (8)</label>
                        <input type="text" disabled value="{{ $pendaftaran->kelas->jadwal ?? '-' }}" class="w-full border-gray-200 bg-gray-50 rounded-md shadow-sm text-gray-500 sm:text-sm cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status (7)</label>
                        <p class="text-xs text-blue-600 mb-1">Pilih 'Aktif' untuk memverifikasi pembayaran.</p>
                        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="Menunggu Pembayaran" {{ $pendaftaran->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="Aktif" {{ $pendaftaran->status == 'Aktif' ? 'selected' : '' }}>Aktif (Verifikasi Lunas)</option>
                            <option value="Lulus" {{ $pendaftaran->status == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                            <option value="Batal" {{ $pendaftaran->status == 'Batal' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>

                    <div class="pt-2 border-t mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Transfer (9)</label>
                        @if($pendaftaran->pembayaran && $pendaftaran->pembayaran->bukti_transfer)
                            <a href="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_transfer) }}" target="_blank" class="block border border-gray-200 p-1 w-max rounded hover:border-blue-500 transition shadow-sm">
                                <img src="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_transfer) }}" alt="Bukti TF" class="h-32 w-auto object-cover rounded">
                            </a>
                            <p class="text-xs text-gray-500 mt-1">Klik gambar untuk melihat resolusi penuh.</p>
                        @else
                            <div class="bg-gray-50 text-gray-500 text-sm p-4 rounded border border-gray-200 text-center">
                                Belum ada bukti transfer yang diunggah.
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            <div class="flex justify-end space-x-3 mt-10 border-t pt-6">
                <a href="{{ route('peserta.index') }}" class="px-6 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
