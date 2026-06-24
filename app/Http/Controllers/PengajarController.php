<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajarController extends Controller
{
    public function index()
    {
        $pengajarId = Auth::guard('pengajar')->id();
        $totalKelas = \App\Models\Kelas::where('pengajar_id', $pengajarId)->count();
        return view('pengajar.dashboard', compact('totalKelas'));
    }

    public function kelas()
    {
        $pengajarId = Auth::guard('pengajar')->id();
        $kelasList = \App\Models\Kelas::withCount(['pendaftarans as peserta_count' => function ($query) {
                $query->where('status', 'Aktif');
            }])
            ->where('pengajar_id', $pengajarId)
            ->get();

        return view('pengajar.kelas.index', compact('kelasList'));
    }

    public function showKelas($id)
    {
        $pengajarId = Auth::guard('pengajar')->id();
        $kelas = \App\Models\Kelas::with('programKursus')
            ->where('pengajar_id', $pengajarId)
            ->findOrFail($id);

        $kelas->deskripsi = $kelas->programKursus->deskripsi ?? '-';

        $pendaftarans = \App\Models\Pendaftaran::with('user')
            ->where('kelas_id', $id)
            ->where('status', 'Aktif')
            ->get();

        $pesertaList = $pendaftarans->map(function ($pendaftaran) {
            return (object)[
                'id' => $pendaftaran->user->id,
                'nama' => $pendaftaran->user->name,
                'email' => $pendaftaran->user->email,
                'no_hp' => $pendaftaran->user->no_hp,
            ];
        });

        return view('pengajar.kelas.show', compact('kelas', 'pesertaList'));
    }
}
