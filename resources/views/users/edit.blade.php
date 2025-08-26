@extends('layouts.app')

@section('content')
<div class="container mx-auto py-4">
    @php $role = $user->role ?? request('role', 'mahasiswa'); @endphp
    <h1 class="text-2xl font-bold mb-4">Edit {{ ucfirst($role) }}</h1>
    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama</label>
            <input type="text" name="name" class="w-full border px-3 py-2 rounded" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                @if($role === 'dosen')
                    NIP
                @else
                    NIM
                @endif
            </label>
            <input type="text" name="{{ $role === 'dosen' ? 'nip' : 'nim' }}" class="w-full border px-3 py-2 rounded" value="{{ old($role === 'dosen' ? 'nip' : 'nim', $role === 'dosen' ? $user->nip : $user->nim) }}" required>
            @if($role === 'dosen')
                @error('nip')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
            @else
                @error('nim')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
            @endif
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Email</label>
            <input type="email" name="email" class="w-full border px-3 py-2 rounded" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Password (isi jika ingin ganti)</label>
            <input type="password" name="password" class="w-full border px-3 py-2 rounded">
            @error('password')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        @if($user->photo)
            <div class="mb-4">
                <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" class="w-24 h-24 rounded-full object-cover mb-2">
            </div>
        @endif
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Foto Profil</label>
            <input type="file" name="photo" class="w-full border px-3 py-2 rounded">
            @error('photo')<div class="text-red-500 text-sm">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
        <a href="{{ route('users.index') }}" class="ml-2 text-gray-600">Kembali</a>
    </form>
</div>
@endsection 