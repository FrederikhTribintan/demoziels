<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PengajarController extends Controller
{
    public function index()
    {
        $pengajars = Pengajar::latest()->get();
        return view('admin.pengajar.index', compact('pengajars'));
    }

    public function create()
    {
        return view('admin.pengajar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengajars'],
            'no_hp' => ['required', 'string', 'max:20'],
            'bidang_keahlian' => ['required', 'string', 'max:255'],
            'sertifikat_kompetensi' => ['required', 'file', 'mimes:pdf', 'max:10240'],
            'password' => ['required', Rules\Password::defaults()],
        ]);
        
        $path = $request->file('sertifikat_kompetensi')->store('sertifikat_pengajar', 'public');

        Pengajar::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'bidang_keahlian' => $request->bidang_keahlian,
            'sertifikat_kompetensi' => $path,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.pengajar.index')->with('success', 'Akun pengajar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        return view('admin.pengajar.edit', compact('pengajar'));
    }

    public function update(Request $request, $id)
    {
        $pengajar = Pengajar::findOrFail($id);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengajars,email,'.$id],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'bidang_keahlian' => ['nullable', 'string', 'max:255'],
            'sertifikat_kompetensi' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $pengajar->name = $request->name;
        $pengajar->email = $request->email;
        if($request->no_hp) $pengajar->no_hp = $request->no_hp;
        if($request->bidang_keahlian) $pengajar->bidang_keahlian = $request->bidang_keahlian;
        
        if ($request->hasFile('sertifikat_kompetensi')) {
            if ($pengajar->sertifikat_kompetensi) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pengajar->sertifikat_kompetensi);
            }
            $pengajar->sertifikat_kompetensi = $request->file('sertifikat_kompetensi')->store('sertifikat_pengajar', 'public');
        }
        
        if ($request->filled('password')) {
            $pengajar->password = Hash::make($request->password);
        }
        
        $pengajar->save();

        return redirect()->route('admin.pengajar.index')->with('success', 'Akun pengajar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengajar = Pengajar::findOrFail($id);
        if ($pengajar->sertifikat_kompetensi) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($pengajar->sertifikat_kompetensi);
        }
        $pengajar->delete();

        return redirect()->route('admin.pengajar.index')->with('success', 'Akun pengajar berhasil dihapus!');
    }
}
