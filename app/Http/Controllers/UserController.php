<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peserta;
use App\Models\ProgramKursus;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index()
    {
        $kelasAktif = Pendaftaran::with(['kelas.programKursus', 'kelas.pengajar'])
            ->where('user_id', Auth::id())
            ->where('status', 'Aktif')
            ->get();

        return view('user.dashboard', compact('kelasAktif'));
    }

    public function profile()
    {
        $user = Auth::user();
        
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'string', 'in:Laki-Laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', Rules\Password::defaults()];
        }

        $validated = $request->validate($rules);

        // Update User Model directly based on the new schema mapped to the Class Diagram
        $user->name = $request->name;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->gender = $request->gender;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile berhasil diperbarui!');
    }

    public function daftarKursus()
    {
        // Fetch all classes and their associated Program Kursus from Database
        $kelasList = Kelas::with('programKursus')->get();

        return view('user.daftar_kursus', compact('kelasList'));
    }

    public function simpanPendaftaran(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $user = Auth::user();

        // Check if already registered
        $existing = Pendaftaran::where('user_id', $user->id)
            ->where('kelas_id', $request->kelas_id)
            ->first();

        if ($existing) {
            return back()->withErrors(['Daftar' => 'Anda sudah terdaftar di kelas ini!']);
        }

        Pendaftaran::create([
            'user_id' => $user->id,
            'kelas_id' => $request->kelas_id,
            'status' => 'Menunggu Pembayaran',
        ]);

        return redirect()->route('user.status-pembayaran')->with('success', 'Berhasil mendaftar! Silahkan lanjutkan ke proses pembayaran.');
    }

    public function statusPembayaran()
    {
        $user = Auth::user();
        
        // Let's get all Pendaftaran for this user
        $pendaftarans = Pendaftaran::with(['pembayaran', 'kelas.programKursus'])
            ->where('user_id', $user->id)
            ->latest('tanggal_daftar')
            ->get();

        return view('user.status_pembayaran', compact('pendaftarans'));
    }

    public function uploadPembayaran(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();
        $pendaftaran = Pendaftaran::where('id', $request->pendaftaran_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($request->hasFile('bukti_transfer')) {
            $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
            
            // Replaces or creates payment record
            $pembayaran = $pendaftaran->pembayaran;
            
            if ($pembayaran) {
                if ($pembayaran->bukti_transfer) {
                    Storage::disk('public')->delete($pembayaran->bukti_transfer);
                }
                $pembayaran->update([
                    'bukti_transfer' => $path,
                    'status' => 'Pending',
                ]);
            } else {
                Pembayaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'bukti_transfer' => $path,
                    'status' => 'Pending'
                ]);
            }
        }

        // Notify Admins
        $admins = \App\Models\Admin::get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PaymentUploadedNotification($pendaftaran, $user));

        return redirect()->route('user.status-pembayaran')->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
    }
}
