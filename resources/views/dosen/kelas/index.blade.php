@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Daftar Kelas Saya</h2>
        <a href="{{ route('dosen.kelas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Kelas</a>
    </div>
    <a href="{{ route('dosen.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded shadow p-4">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left">#</th>
                    <th class="text-left">Nama Kelas</th>
                    <th class="text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $i => $k)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>
                        <a href="{{ route('dosen.kelas.edit', $k->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                        <form action="{{ route('dosen.kelas.destroy', $k->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus kelas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-gray-500">Belum ada kelas.</td>
                    <td></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection 