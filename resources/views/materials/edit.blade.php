@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Edit Materi</h1>
    <form action="{{ route('materials.update', $material) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Judul</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" value="{{ old('title', $material->title) }}" required>
            @error('title')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Deskripsi</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded">{{ old('description', $material->description) }}</textarea>
            @error('description')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">File Materi (PDF, DOC, DOCX, PPT, PPTX, max 10MB)</label>
            <input type="file" name="file" class="w-full border px-3 py-2 rounded">
            <div class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti file.</div>
            @if($material->file_path)
                <div class="mt-1"><a href="{{ route('materials.download', $material) }}" class="text-blue-600 hover:underline text-sm">Download file saat ini</a></div>
            @endif
            @error('file')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('materials.index') }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection 