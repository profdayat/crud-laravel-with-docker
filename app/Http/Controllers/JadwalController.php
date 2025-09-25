<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Jadwal; // ← ini penting

class JadwalController extends Controller
{
    public function index()
    {
        // ambil semua data dari tabel jadwal
        $jadwal = DB::table('jadwal')->get();

        // kirim data ke view resources/views/jadwal/index.blade.php
        return view('jadwal.index', compact('jadwal'));
    }

    // tampilkan form tambah data
    public function create()
    {
        return view('jadwal.create'); // nanti bikin view create.blade.php
    }

    // simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required|string|max:255',
            'seragam' => 'required|string|max:255',
        ]);

        Jadwal::create([
            'hari' => $request->hari,
            'seragam' => $request->seragam,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Jadwal::findOrFail($id);
        return view('jadwal.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Jadwal::findOrFail($id);

        $request->validate([
            'hari' => 'required|string|max:255',
            'seragam' => 'required|string|max:255',
        ]);

        $item->update([
            'hari' => $request->hari,
            'seragam' => $request->seragam,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Jadwal::findOrFail($id);
        $item->delete();
        return redirect()->route('jadwal.index')->with('success', 'Data berhasil dihapus');
    }
}
