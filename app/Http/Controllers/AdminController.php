<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Pendaftaran;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function laporan()
    {
        // 1. Dapatkan daftar kelas beserta jumlah peserta yang statusnya 'Aktif'
        $kelasList = Kelas::with('programKursus')
            ->withCount(['pendaftarans as peserta_aktif_count' => function ($query) {
                $query->where('status', 'Aktif');
            }])
            ->get();

        // 2. Hitung total keseluruhan peserta aktif
        $totalPeserta = Pendaftaran::where('status', 'Aktif')->count();

        // 3. Ambil daftar detail peserta aktif
        $daftarPesertaAktif = Pendaftaran::with(['user', 'kelas.programKursus'])
            ->where('status', 'Aktif')
            ->latest('updated_at')
            ->get();

        return view('admin.laporan.index', compact('kelasList', 'totalPeserta', 'daftarPesertaAktif'));
    }
}