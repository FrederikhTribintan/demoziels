<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demo;

class AdminDemoController extends Controller
{
    public function index()
    {
        $demos = Demo::latest()->get();
        return view('admin.demo.index', compact('demos'));
    }

    public function create()
    {
        return view('admin.demo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_demo' => 'required|string|max:255',
            'link_video' => 'nullable|string|url|max:255',
        ]);

        Demo::create($validated);

        return redirect()->route('admin.demo.index')->with('success', 'Data Demo berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $demo = Demo::findOrFail($id);
        return view('admin.demo.edit', compact('demo'));
    }

    public function update(Request $request, $id)
    {
        $demo = Demo::findOrFail($id);

        $validated = $request->validate([
            'judul_demo' => 'required|string|max:255',
            'link_video' => 'nullable|string|url|max:255',
        ]);

        $demo->update($validated);

        return redirect()->route('admin.demo.index')->with('success', 'Data Demo berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $demo = Demo::findOrFail($id);
        $demo->delete();

        return redirect()->route('admin.demo.index')->with('success', 'Data Demo berhasil dihapus!');
    }
}
