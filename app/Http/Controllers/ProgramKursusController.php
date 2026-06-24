<?php

namespace App\Http\Controllers;

use App\Models\ProgramKursus;
use Illuminate\Http\Request;

class ProgramKursusController extends Controller
{
    public function index()
    {
        $kursuses = ProgramKursus::latest()->get();
        return view('admin.kursus.index', compact('kursuses'));
    }
    
    public function create()
    {
        return view('admin.kursus.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'harga' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        ProgramKursus::create($validated);

        return redirect()->route('kursus.index')->with('success', 'Program Kursus berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kursus = ProgramKursus::findOrFail($id);
        return view('admin.kursus.edit', compact('kursus'));
    }

    public function update(Request $request, $id)
    {
        $kursus = ProgramKursus::findOrFail($id);

        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'harga' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $kursus->update($validated);

        return redirect()->route('kursus.index')->with('success', 'Program Kursus berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kursus = ProgramKursus::findOrFail($id);
        $kursus->delete();

        return redirect()->route('kursus.index')->with('success', 'Program Kursus berhasil dihapus!');
    }
}
