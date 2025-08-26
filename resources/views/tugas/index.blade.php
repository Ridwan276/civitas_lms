@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Daftar Tugas</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif
    @php $user = auth()->user(); @endphp
    @if($user && $user->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    @else
        <a href="{{ route('dosen.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    @endif
    <a href="{{ route('dosen.tugas.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Buat Tugas</a>
    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border">Judul</th>
                <th class="py-2 px-4 border">Deskripsi</th>
                <th class="py-2 px-4 border">Deadline</th>
                <th class="py-2 px-4 border">File</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugas as $tuga)
                <tr>
                    <td class="py-2 px-4 border">{{ $tuga->judul }}</td>
                    <td class="py-2 px-4 border">{{ $tuga->deskripsi }}</td>
                    <td class="py-2 px-4 border">{{ $tuga->deadline ? \Carbon\Carbon::parse($tuga->deadline)->format('d M Y H:i') : '-' }}</td>
                    <td class="py-2 px-4 border">
                        @if($tuga->file_path)
                            <a href="{{ route('dosen.tugas.download', $tuga->id) }}" class="bg-green-500 text-white px-2 py-1 rounded">Download</a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('dosen.tugas.edit', $tuga->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded ml-1">Edit</a>
                        <form action="{{ route('dosen.tugas.destroy', $tuga->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin hapus tugas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded ml-1">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-2 px-4 border text-center">Belum ada tugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 