<?php
namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\User;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    // List nilai
    public function index()
    {
        $nilais = Nilai::with(['mahasiswa', 'tugas'])->where('user_id', Auth::id())->latest()->get();
        return view('nilai.index', compact('nilais'));
    }

    // Form tambah nilai
    public function create()
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        $tugas = Tugas::where('user_id', Auth::id())->get();
        return view('nilai.create', compact('mahasiswa', 'tugas'));
    }

    // Simpan nilai
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'tugas_id' => 'nullable|exists:tugas,id',
            'nilai' => 'required|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);
        Nilai::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'tugas_id' => $request->tugas_id,
            'nilai' => $request->nilai,
            'keterangan' => $request->keterangan,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('dosen.nilai.index')->with('success', 'Nilai berhasil ditambahkan!');
    }

    // Form edit nilai
    public function edit(Nilai $nilai)
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        $tugas = Tugas::where('user_id', Auth::id())->get();
        return view('nilai.edit', compact('nilai', 'mahasiswa', 'tugas'));
    }

    // Update nilai
    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'tugas_id' => 'nullable|exists:tugas,id',
            'nilai' => 'required|numeric|min:0|max:100',
            'keterangan' => 'nullable|string',
        ]);
        $nilai->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'tugas_id' => $request->tugas_id,
            'nilai' => $request->nilai,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('dosen.nilai.index')->with('success', 'Nilai berhasil diupdate!');
    }

    // Hapus nilai
    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('dosen.nilai.index')->with('success', 'Nilai berhasil dihapus!');
    }
} 