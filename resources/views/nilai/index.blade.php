@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Nilai</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif
    <a href="{{ route('dosen.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    <a href="{{ route('dosen.nilai.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Nilai</a>
    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border">Mahasiswa</th>
                <th class="py-2 px-4 border">Tugas</th>
                <th class="py-2 px-4 border">Nilai</th>
                <th class="py-2 px-4 border">Keterangan</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($nilais as $nilai)
                <tr>
                    <td class="py-2 px-4 border">{{ $nilai->mahasiswa->name ?? '-' }}</td>
                    <td class="py-2 px-4 border">{{ $nilai->tugas->judul ?? '-' }}</td>
                    <td class="py-2 px-4 border">{{ $nilai->nilai }}</td>
                    <td class="py-2 px-4 border">{{ $nilai->keterangan }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('dosen.nilai.edit', $nilai->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded ml-1">Edit</a>
                        <form action="{{ route('dosen.nilai.destroy', $nilai->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus nilai?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded ml-1">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-2 px-4 border text-center">Belum ada nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 