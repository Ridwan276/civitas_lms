@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto mt-10">
    <div class="bg-white rounded shadow p-6">
        <h2 class="text-xl font-bold mb-4">Tambah Kelas Baru</h2>
        <a href="{{ route('dosen.kelas.index') }}" class="text-blue-500 hover:underline text-sm mb-4 inline-block">&larr; Kembali ke daftar kelas</a>
        <form action="{{ route('dosen.kelas.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama Kelas</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-2" required>
                @error('nama')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
            <div class="flex justify-end">
                <a href="{{ route('dosen.kelas.index') }}" class="mr-2 px-4 py-2 bg-gray-200 rounded">Batal</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection 