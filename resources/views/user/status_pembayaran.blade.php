@extends('layouts.user')

@section('page_title', 'Status Pendaftaran & Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pt-6">

    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative text-center" role="alert">
            <span class="block sm:inline whitespace-pre-line">{{ session('success') }}</span>
        </div>
    @endif
    
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-center">
            <ul class="list-disc list-inside text-sm inline-block text-left">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="text-center space-y-3 mb-10">
        <h1 class="text-4xl font-black text-gray-900 uppercase tracking-widest">Informasi Pembayaran</h1>
        <p class="text-gray-500">Kelola dan selesaikan pembayaran untuk kelas-kelas yang telah Anda daftar.</p>
    </div>

    @if($pendaftarans->count() > 0)
        <!-- Bank Details Box (Diletakkan di atas agar mudah terlihat) -->
        <div class="border border-gray-800 bg-white rounded-xl p-8 text-center shadow-sm mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Rekening Pembayaran Resmi Ziels Bahasa</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm font-bold text-gray-800 tracking-wider">
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-blue-600 mb-1">BCA</p>
                    <p class="text-lg">1234 567 890</p>
                    <p class="text-xs text-gray-500 font-normal mt-1">a.n. Ziels Bahasa</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-blue-800 mb-1">MANDIRI</p>
                    <p class="text-lg">123 4567 890</p>
                    <p class="text-xs text-gray-500 font-normal mt-1">a.n. Ziels Bahasa</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <p class="text-orange-600 mb-1">BRI</p>
                    <p class="text-lg">123 4567 890</p>
                    <p class="text-xs text-gray-500 font-normal mt-1">a.n. Ziels Bahasa</p>
                </div>
            </div>
            <p class="text-sm font-bold text-gray-800 mt-8 mb-0 pb-0">
                Lakukan transfer sesuai nominal masing-masing kelas, lalu upload buktinya pada form di bawah.
            </p>
        </div>

        <div class="space-y-8 pb-12">
        @foreach($pendaftarans as $pendaftaran)
            <div class="bg-white border rounded-xl shadow-sm overflow-hidden 
                {{ $pendaftaran->status == 'Menunggu Pembayaran' ? 'border-red-200' : ($pendaftaran->status == 'Aktif' ? 'border-emerald-200' : 'border-blue-200') }}">
                
                {{-- Header Class Info --}}
                <div class="p-6 bg-gray-50 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-900 mb-1">{{ $pendaftaran->kelas->nama_kelas }}</h2>
                        <p class="text-blue-600 font-medium text-sm">{{ $pendaftaran->kelas->programKursus->nama_program ?? 'Program Reguler' }}</p>
                    </div>
                    <div class="text-left md:text-right">
                        <div class="text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">Status</div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                            {{ $pendaftaran->status == 'Menunggu Pembayaran' ? 'bg-red-100 text-red-800' : ($pendaftaran->status == 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $pendaftaran->pembayaran ? ($pendaftaran->pembayaran->status == 'Verified' ? 'Aktif' : 'Menunggu Verifikasi') : $pendaftaran->status }}
                        </span>
                    </div>
                </div>

                {{-- Body Payment Upload --}}
                <div class="p-6">
                    @if(($pendaftaran->pembayaran && $pendaftaran->pembayaran->status == 'Verified') || $pendaftaran->status == 'Aktif')
                        <div class="text-center py-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 mb-4">
                                <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Pembayaran Berhasil Terverifikasi!</h3>
                            <p class="text-gray-500 mb-6">Anda sudah bisa melihat jadwal kelas ini di halaman Dashboard.</p>
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-bold rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                                Ke Dashboard Pembelajaran
                            </a>
                        </div>
                    @else
                        <div class="flex flex-col md:flex-row gap-8">
                            {{-- Form Upload --}}
                            <div class="flex-1">
                                <form action="{{ route('user.upload-pembayaran') }}" method="POST" enctype="multipart/form-data" class="h-full">
                                    @csrf
                                    <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">
                                    
                                    <div class="border-2 border-dashed border-gray-300 hover:border-blue-400 bg-gray-50 hover:bg-blue-50 transition-colors rounded-xl p-8 text-center cursor-pointer relative group flex flex-col items-center justify-center h-full min-h-[220px]" onclick="document.getElementById('bukti_transfer_{{ $pendaftaran->id }}').click()">
                                        
                                        <input type="file" name="bukti_transfer" id="bukti_transfer_{{ $pendaftaran->id }}" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/png, image/jpeg, image/jpg" onchange="this.form.submit()">
                                        
                                        <svg class="w-12 h-12 text-gray-400 group-hover:text-blue-500 mb-4 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        
                                        <div class="bg-white border border-gray-200 rounded-md px-4 py-2 text-sm font-medium text-gray-700 shadow-sm pointer-events-none mb-2">
                                            Pilih File Bukti Transfer
                                        </div>
                                        <p class="text-xs text-gray-500 font-medium pt-1">Format: JPG, JPEG, PNG (Maks 2MB)</p>
                                    </div>
                                </form>
                            </div>

                            {{-- Preview Uploaded --}}
                            @if($pendaftaran->pembayaran && $pendaftaran->pembayaran->bukti_transfer)
                            <div class="md:w-1/3 flex flex-col items-center justify-center bg-gray-50 rounded-xl p-4 border border-gray-200">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-3 text-center">Bukti Terkirim</p>
                                <div class="relative group w-full h-48 overflow-hidden rounded-lg border border-gray-300 bg-white">
                                    <img src="{{ asset('storage/' . $pendaftaran->pembayaran->bukti_transfer) }}" alt="Bukti Transfer" class="w-full h-full object-contain object-center group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <p class="text-xs text-blue-600 mt-3 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Menunggu verifikasi admin
                                </p>
                            </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Belum Ada Pendaftaran</h3>
            <p class="text-gray-500 mb-6 max-w-md mx-auto">Anda belum mendaftar di kelas manapun, sehingga tidak ada tagihan pembayaran saat ini.</p>
            <a href="{{ route('user.daftar-kursus') }}" class="inline-flex items-center px-6 py-2 border border-transparent text-sm font-bold rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                Lihat Daftar Kursus
            </a>
        </div>
    @endif

</div>
@endsection
