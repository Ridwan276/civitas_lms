@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Edit Tugas</h1>
    <form action="{{ route('dosen.tugas.update', $tuga->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Judul</label>
            <input type="text" name="judul" class="w-full border px-3 py-2 rounded" value="{{ old('judul', $tuga->judul) }}" required>
            @error('judul')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border px-3 py-2 rounded">{{ old('deskripsi', $tuga->deskripsi) }}</textarea>
            @error('deskripsi')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">File Tugas (opsional, max 10MB)</label>
            <input type="file" name="file" class="w-full border px-3 py-2 rounded">
            <div class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti file.</div>
            @if($tuga->file_path)
                <div class="mt-1"><a href="{{ route('dosen.tugas.download', $tuga->id) }}" class="text-blue-600 hover:underline text-sm">Download file saat ini</a></div>
            @endif
            @error('file')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Deadline (opsional)</label>
            <input type="datetime-local" name="deadline" class="w-full border px-3 py-2 rounded" value="{{ old('deadline', $tuga->deadline ? date('Y-m-d\TH:i', strtotime($tuga->deadline)) : '') }}">
            @error('deadline')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('dosen.tugas.index') }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection 