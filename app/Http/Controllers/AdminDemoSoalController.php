<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DemoSoal;
use App\Models\Demo;

class AdminDemoSoalController extends Controller
{
    public function index($demoId)
    {
        $demo = Demo::findOrFail($demoId);
        $soals = DemoSoal::where('demo_id', $demoId)->latest()->get();
        return view('admin.demo_soal.index', compact('demo', 'soals'));
    }

    public function create($demoId)
    {
        $demo = Demo::findOrFail($demoId);
        return view('admin.demo_soal.create', compact('demo'));
    }

    public function store(Request $request, $demoId)
    {
        $demo = Demo::findOrFail($demoId);

        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'jawaban_benar' => 'required|string|in:A,B,C,D,a,b,c,d',
        ]);
        
        $validated['jawaban_benar'] = strtoupper($validated['jawaban_benar']);
        $validated['demo_id'] = $demo->id;

        DemoSoal::create($validated);

        return redirect()->route('admin.demo.soal.index', $demo->id)->with('success', 'Soal berhasil ditambahkan!');
    }

    public function edit($demoId, $soalId)
    {
        $demo = Demo::findOrFail($demoId);
        $soal = DemoSoal::findOrFail($soalId);
        return view('admin.demo_soal.edit', compact('demo', 'soal'));
    }

    public function update(Request $request, $demoId, $soalId)
    {
        $demo = Demo::findOrFail($demoId);
        $soal = DemoSoal::findOrFail($soalId);

        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'jawaban_benar' => 'required|string|in:A,B,C,D,a,b,c,d',
        ]);
        
        $validated['jawaban_benar'] = strtoupper($validated['jawaban_benar']);

        $soal->update($validated);

        return redirect()->route('admin.demo.soal.index', $demo->id)->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy($demoId, $soalId)
    {
        $demo = Demo::findOrFail($demoId);
        $soal = DemoSoal::findOrFail($soalId);
        $soal->delete();

        return redirect()->route('admin.demo.soal.index', $demo->id)->with('success', 'Soal berhasil dihapus!');
    }
}
