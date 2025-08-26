<?php
namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    // List materi
    public function index()
    {
        $materials = Material::with('user')->latest()->get();
        return view('materials.index', compact('materials'));
    }

    // Form upload
    public function create()
    {
        return view('materials.create');
    }

    // Proses upload
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,jpg,png,jpeg,csv|max:10240',
        ]);

        $filePath = $request->file('file')->store('materials', 'public');

        Material::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dosen.materials.index')->with('success', 'Materi berhasil diupload!');
    }

    // Download file
    public function download(Material $material)
    {
        return Storage::disk('public')->download($material->file_path);
    }

    // Form edit materi
    public function edit(Material $material)
    {
        return view('materials.edit', compact('material'));
    }

    // Proses update materi
    public function update(Request $request, Material $material)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,zip,rar,jpg,png,jpeg,csv|max:10240',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($material->file_path) {
                \Storage::disk('public')->delete($material->file_path);
            }
            $data['file_path'] = $request->file('file')->store('materials', 'public');
        }
        $material->update($data);
        return redirect()->route('dosen.materials.index')->with('success', 'Materi berhasil diupdate!');
    }

    // Hapus materi
    public function destroy(Material $material)
    {
        if ($material->file_path) {
            \Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();
        return redirect()->route('dosen.materials.index')->with('success', 'Materi berhasil dihapus!');
    }
} 