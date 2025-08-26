<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    // Tampilkan daftar kelas milik dosen
    public function index()
    {
        $user = Auth::user();
        $kelas = $user->kelasDibimbing()->get();
        return view('dosen.kelas.index', compact('kelas'));
    }

    // Tampilkan form tambah kelas
    public function create()
    {
        return view('dosen.kelas.create');
    }

    // Simpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);
        $user = Auth::user();
        Kelas::create([
            'nama' => $request->nama,
            'dosen_id' => $user->id,
        ]);
        return redirect()->route('dosen.kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    // Tampilkan form edit kelas
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('dosen.kelas.edit', compact('kelas'));
    }

    // Update kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);
        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama' => $request->nama,
        ]);
        return redirect()->route('dosen.kelas.index')->with('success', 'Kelas berhasil diupdate!');
    }

    // Hapus kelas
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect()->route('dosen.kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    // Tampilkan daftar semua kelas untuk admin
    public function indexAdmin()
    {
        $kelas = \App\Models\Kelas::with('dosen')->get();
        return view('admin.kelas.index', compact('kelas'));
    }
} 