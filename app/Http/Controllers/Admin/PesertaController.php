<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesertaController extends Controller
{
    public function index()
    {
        // Fetch Pendaftarans so we can merge User profile and Registration in one table
        $pendaftarans = Pendaftaran::with(['user', 'kelas.programKursus', 'pembayaran'])->latest()->get();
        return view('admin.peserta.index', compact('pendaftarans'));
    }

    public function create()
    {
        return redirect()->route('peserta.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('peserta.index');
    }

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'kelas.programKursus', 'pembayaran'])->findOrFail($id);
        return view('admin.peserta.edit', compact('pendaftaran'));
    }

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $user = $pendaftaran->user;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'no_hp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'gender' => 'nullable|string|in:Laki-Laki,Perempuan',
            'status' => 'required|string|in:Menunggu Pembayaran,Aktif,Lulus,Batal'
        ]);

        // 1. Update User Profile
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'gender' => $validated['gender'],
        ]);

        // 2. Update Pendaftaran Status
        $originalStatus = $pendaftaran->status;
        $pendaftaran->update(['status' => $validated['status']]);

        // 3. Auto-sync Pembayaran status if Pendaftaran becomes 'Aktif'
        if ($pendaftaran->pembayaran && $validated['status'] == 'Aktif') {
            $pendaftaran->pembayaran->update(['status' => 'Verified']);
        }

        // 4. Notify User if status changed
        if ($originalStatus !== $validated['status']) {
            $user->notify(new \App\Notifications\PaymentStatusUpdatedNotification($pendaftaran, $validated['status']));
        }

        return redirect()->route('peserta.index')->with('success', 'Data peserta dan status pendaftaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Optionally delete the user account too if requested, but safest is just deleting registration. 
        // We will just delete the Pendaftaran and Pembayaran.
        if ($pendaftaran->pembayaran && $pendaftaran->pembayaran->bukti_transfer) {
            Storage::disk('public')->delete($pendaftaran->pembayaran->bukti_transfer);
        }
        
        $pendaftaran->delete();

        return redirect()->route('peserta.index')->with('success', 'Data pendaftaran peserta berhasil dihapus!');
    }
}
