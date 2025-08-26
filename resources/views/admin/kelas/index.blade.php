@extends('layouts.app')
@section('content')
<div class="container mx-auto py-8">
    <h2 class="text-2xl font-bold mb-4">Daftar Semua Kelas</h2>
    <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-3 inline-block mr-2">Dashboard</a>
    <a href="{{ route('kelas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-3 inline-block">Tambah Kelas</a>
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Nama Kelas</th>
                <th class="px-4 py-2">Dosen</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kelas as $i => $k)
            <tr>
                <td class="px-4 py-2">{{ $i+1 }}</td>
                <td class="px-4 py-2">{{ $k->nama }}</td>
                <td class="px-4 py-2">{{ $k->dosen->name ?? '-' }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('kelas.edit', $k->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus kelas?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center py-4">Belum ada kelas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 