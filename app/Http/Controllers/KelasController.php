<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\ProgramKursus;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Load relationships to display the names instead of IDs
        $kelasList = Kelas::with(['programKursus', 'pengajar'])->latest()->get();
        return view('admin.kelas.index', compact('kelasList'));
    }

    public function create()
    {
        $programs = ProgramKursus::all();
        $pengajars = \App\Models\Pengajar::get();
        return view('admin.kelas.create', compact('programs', 'pengajars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'program_kursus_id' => 'required|exists:program_kursuses,id',
            'pengajar_id' => 'required|exists:pengajars,id',
            'jadwal' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $programs = ProgramKursus::all();
        $pengajars = \App\Models\Pengajar::get();

        return view('admin.kelas.edit', compact('kelas', 'programs', 'pengajars'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'program_kursus_id' => 'required|exists:program_kursuses,id',
            'pengajar_id' => 'required|exists:pengajars,id',
            'jadwal' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $kelas->update($validated);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}
