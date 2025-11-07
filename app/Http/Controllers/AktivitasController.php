<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index()
    {
        $data = Aktivitas::all();
        return view('aktivitas.index', compact('data'));
    }

    public function create()
    {
        return view('aktivitas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_aktivitas' => 'required',
            'deskripsi' => 'required',
            'tanggal' => 'required|date',
            'status' => 'nullable|boolean',
        ]);

        Aktivitas::create($validated);
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function show($id)
    {
        $aktivitas = Aktivitas::findOrFail($id);
        return view('aktivitas.show', compact('aktivitas'));
    }

    public function edit($id)
    {
        $item = Aktivitas::findOrFail($id);
        return view('aktivitas.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Aktivitas::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Aktivitas::findOrFail($id);
        $item->delete();
        return redirect()->route('aktivitas')->with('success', 'Aktivitas berhasil dihapus!');
    }
}
