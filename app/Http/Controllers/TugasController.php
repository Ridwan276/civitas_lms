<?php
namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    // List tugas
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $tugas = Tugas::with('user')->latest()->get();
        } else {
            $tugas = Tugas::with('user')->where('user_id', $user->id)->latest()->get();
        }
        return view('tugas.index', compact('tugas'));
    }

    // Form tambah tugas
    public function create()
    {
        return view('tugas.create');
    }

    // Simpan tugas
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,jpg,png,jpeg,csv|max:10240',
            'deadline' => 'nullable|date',
        ]);
        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'user_id' => Auth::id(),
        ];
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('tugas', 'public');
        }
        Tugas::create($data);
        return redirect()->route('dosen.tugas.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Form edit tugas
    public function edit(Tugas $tuga)
    {
        return view('tugas.edit', ['tuga' => $tuga]);
    }

    // Update tugas
    public function update(Request $request, Tugas $tuga)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,jpg,png,jpeg,csv|max:10240',
            'deadline' => 'nullable|date',
        ]);
        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
        ];
        if ($request->hasFile('file')) {
            if ($tuga->file_path) {
                Storage::disk('public')->delete($tuga->file_path);
            }
            $data['file_path'] = $request->file('file')->store('tugas', 'public');
        }
        $tuga->update($data);
        return redirect()->route('dosen.tugas.index')->with('success', 'Tugas berhasil diupdate!');
    }

    // Hapus tugas
    public function destroy(Tugas $tuga)
    {
        if ($tuga->file_path) {
            Storage::disk('public')->delete($tuga->file_path);
        }
        $tuga->delete();
        return redirect()->route('dosen.tugas.index')->with('success', 'Tugas berhasil dihapus!');
    }

    // Download file tugas
    public function download(Tugas $tuga)
    {
        return Storage::disk('public')->download($tuga->file_path);
    }

    /**
     * Tampilkan daftar tugas untuk mahasiswa.
     */
    public function mahasiswaIndex()
    {
        $tugas = \App\Models\Tugas::latest()->get();
        return view('tugas.mahasiswa_index', compact('tugas'));
    }

    /**
     * Download file tugas untuk mahasiswa.
     */
    public function mahasiswaDownload(Tugas $tuga)
    {
        if (!$tuga->file_path) {
            abort(404, 'File tidak ditemukan');
        }
        return \Storage::disk('public')->download($tuga->file_path);
    }

    /**
     * Upload jawaban tugas oleh mahasiswa.
     */
    public function uploadJawaban(Request $request, Tugas $tuga)
    {
        $request->validate([
            'jawaban' => 'required|mimes:pdf,doc,docx,zip,rar,jpg,png,jpeg|max:10240',
        ]);
        $user = Auth::user();
        $filePath = $request->file('jawaban')->store('jawaban_tugas', 'public');
        \App\Models\JawabanTugas::create([
            'tugas_id' => $tuga->id,
            'mahasiswa_id' => $user->id,
            'file_path' => $filePath,
        ]);
        return redirect()->route('mahasiswa.tugas.index')->with('success', 'Jawaban berhasil diupload!');
    }
} 