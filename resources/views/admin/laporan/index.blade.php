@extends('layouts.admin')

@section('page_title', 'Laporan')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto pb-12">
    <!-- Header -->
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl text-gray-900 font-extrabold tracking-tight">Laporan Sistem</h2>
            <p class="text-sm text-gray-500 mt-1">Ringkasan aktivitas dan performa kelas Ziels Bahasa.</p>
        </div>
    </div>

    <!-- Metrics Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center mb-2 overflow-hidden relative">
            <div class="absolute right-0 top-0 h-full w-2 bg-blue-500"></div>
            <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-5">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Total Peserta Aktif</p>
                <p class="text-3xl font-black text-gray-900">{{ $totalPeserta }}</p>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center mb-2 overflow-hidden relative">
            <div class="absolute right-0 top-0 h-full w-2 bg-emerald-500"></div>
            <div class="p-3 rounded-full bg-emerald-50 text-emerald-600 mr-5">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Total Kelas Tersedia</p>
                <p class="text-3xl font-black text-gray-900">{{ count($kelasList) }}</p>
            </div>
        </div>
    </div>

    <!-- Chart Area -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
        <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-800">Distribusi Peserta per Kelas</h3>
        </div>
        <div class="p-6">
            @if(count($kelasList) > 0)
                <div class="relative h-96 w-full">
                    <canvas id="pesertaChart"></canvas>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500">Belum ada kelas yang didaftarkan.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Participants Table List -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-8">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Daftar Detail Peserta Aktif</h3>
            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                Total: {{ count($daftarPesertaAktif) }} Peserta
            </span>
        </div>
        
        @if(count($daftarPesertaAktif) > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-500 uppercase bg-gray-50/70 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-semibold w-16">No</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Nama Peserta</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Program Kursus</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Nama Kelas</th>
                        <th scope="col" class="px-6 py-4 font-semibold">Waktu Diverifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($daftarPesertaAktif as $index => $peserta)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-500">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold border border-emerald-200 uppercase">
                                    {{ substr($peserta->user->name ?? '?', 0, 1) }}
                                </div>
                                <div class="ml-3">
                                    <p class="font-bold text-gray-900">{{ $peserta->user->name ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $peserta->user->email ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-emerald-600">
                            {{ $peserta->kelas->programKursus->nama_program ?? '-' }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $peserta->kelas->nama_kelas ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">
                            {{ $peserta->updated_at ? $peserta->updated_at->format('d M Y - H:i') : '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada daftar peserta yang aktif saat ini.</p>
        </div>
        @endif
    </div>

</div>

@if(count($kelasList) > 0)
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('pesertaChart').getContext('2d');
        
        // Prepare data from server
        const kelasData = @json($kelasList);
        
        const labels = kelasData.map(kelas => kelas.nama_kelas);
        const dataValues = kelasData.map(kelas => kelas.peserta_aktif_count);
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Peserta Aktif',
                    data: dataValues,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)', // blue-500
                    borderColor: 'rgba(37, 99, 235, 1)',      // blue-600
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0 // No decimals for user counts
                        },
                        grid: {
                            color: '#f3f4f6', // gray-100
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)', // gray-900
                        titleFont: {
                            family: 'Inter',
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            family: 'Inter',
                            size: 13
                        },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Peserta Aktif';
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endsection
