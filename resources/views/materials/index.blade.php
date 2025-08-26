@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Materi</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif
    @php $user = auth()->user(); @endphp
    @if($user && $user->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    @else
        <a href="{{ route('dosen.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    @endif
    <a href="{{ route('dosen.materials.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Upload Materi</a>
    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border">Judul</th>
                <th class="py-2 px-4 border">Deskripsi</th>
                <th class="py-2 px-4 border">Pengupload</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materials as $material)
                <tr>
                    <td class="py-2 px-4 border">{{ $material->title }}</td>
                    <td class="py-2 px-4 border">{{ $material->description }}</td>
                    <td class="py-2 px-4 border">{{ $material->user->name ?? '-' }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('dosen.materials.download', $material) }}" class="bg-green-500 text-white px-2 py-1 rounded">Download</a>
                        <a href="{{ route('dosen.materials.edit', $material) }}" class="bg-yellow-500 text-white px-2 py-1 rounded ml-1">Edit</a>
                        <form action="{{ route('dosen.materials.destroy', $material) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus materi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded ml-1">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-2 px-4 border text-center">Belum ada materi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 