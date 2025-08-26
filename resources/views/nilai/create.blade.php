@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Tambah Nilai</h1>
    <a href="{{ route('dosen.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    <form action="{{ route('dosen.nilai.store') }}" method="POST" class="bg-white p-6 rounded shadow-md">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Mahasiswa</label>
            <select name="mahasiswa_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}" {{ old('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>{{ $mhs->name }} ({{ $mhs->nim ?? '-' }})</option>
                @endforeach
            </select>
            @error('mahasiswa_id')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Tugas (opsional)</label>
            <select name="tugas_id" class="w-full border px-3 py-2 rounded">
                <option value="">-- Pilih Tugas --</option>
                @foreach($tugas as $tgs)
                    <option value="{{ $tgs->id }}" {{ old('tugas_id') == $tgs->id ? 'selected' : '' }}>{{ $tgs->judul }}</option>
                @endforeach
            </select>
            @error('tugas_id')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nilai</label>
            <input type="number" name="nilai" class="w-full border px-3 py-2 rounded" value="{{ old('nilai') }}" min="0" max="100" required>
            @error('nilai')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Keterangan (opsional)</label>
            <input type="text" name="keterangan" class="w-full border px-3 py-2 rounded" value="{{ old('keterangan') }}">
            @error('keterangan')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('dosen.nilai.index') }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection 