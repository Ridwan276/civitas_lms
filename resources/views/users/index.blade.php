@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    <h1 class="text-2xl font-bold mb-4">Daftar {{ ucfirst($role ?? 'mahasiswa') }}</h1>
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-4 rounded">{{ session('success') }}</div>
    @endif
    <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded mb-4 inline-block mr-2">Dashboard</a>
    <a href="{{ route('users.create', ['role' => $role ?? 'mahasiswa']) }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah {{ ucfirst($role ?? 'mahasiswa') }}</a>
    <table class="min-w-full bg-white border">
        <thead>
            <tr>
                <th class="py-2 px-4 border">Foto</th>
                <th class="py-2 px-4 border">Nama</th>
                <th class="py-2 px-4 border">
                    @if(($role ?? 'mahasiswa') === 'dosen')
                        NIP
                    @else
                        NIM
                    @endif
                </th>
                <th class="py-2 px-4 border">Email</th>
                <th class="py-2 px-4 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td class="py-2 px-4 border">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" class="w-12 h-12 rounded-full object-cover">
                        @else
                            -
                        @endif
                    </td>
                    <td class="py-2 px-4 border">{{ $user->name }}</td>
                    <td class="py-2 px-4 border">
                        @if(($role ?? 'mahasiswa') === 'dosen')
                            {{ $user->nip }}
                        @else
                            {{ $user->nim }}
                        @endif
                    </td>
                    <td class="py-2 px-4 border">{{ $user->email }}</td>
                    <td class="py-2 px-4 border">
                        <a href="{{ route('users.edit', $user) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-2 px-4 border text-center">Belum ada mahasiswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 