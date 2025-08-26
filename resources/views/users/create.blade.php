@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    @php $role = request('role', 'mahasiswa'); @endphp
    <h1 class="text-2xl font-bold mb-4">Tambah {{ ucfirst($role) }}</h1>
    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf
        <input type="hidden" name="role" value="{{ $role }}">
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ old('name') }}" required>
            @error('name')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                @if($role === 'dosen') NIP @else NIM @endif
            </label>
            <input type="text" name="{{ $role === 'dosen' ? 'nip' : 'nim' }}" class="w-full border px-3 py-2 rounded" value="{{ old($role === 'dosen' ? 'nip' : 'nim') }}" required>
            @if($role === 'dosen')
                @error('nip')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
            @else
                @error('nim')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
            @endif
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Foto Profil</label>
            <input type="file" name="photo" class="w-full border px-3 py-2 rounded">
            @error('photo')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('users.index', ['role' => $role]) }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection 