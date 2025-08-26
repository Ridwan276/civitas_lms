@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <div class="bg-white rounded-xl shadow p-8 flex flex-col md:flex-row gap-8 items-center">
        {{-- Foto Profil --}}
        <div class="flex-shrink-0">
            <img src="{{ $user->profile && $user->profile->foto ? asset('storage/' . $user->profile->foto) : asset('gue.jpg') }}"
                 alt="Foto Profil"
                 class="w-40 h-40 rounded-full object-cover border-4 border-blue-200 shadow">
            <div class="mt-2 text-center">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold text-white {{ $user->role == 'admin' ? 'bg-blue-700' : ($user->role == 'dosen' ? 'bg-purple-600' : 'bg-blue-400') }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>
        {{-- Biodata --}}
        <div class="flex-1 w-full">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">{{ $user->name ?? '-' }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">
                <div class="text-gray-500">NIK</div>
                <div class="font-semibold">{{ $user->nik ?? '-' }}</div>
                <div class="text-gray-500">NPWP</div>
                <div class="font-semibold">{{ $user->npwp ?? '-' }}</div>
                <div class="text-gray-500">NIM</div>
                <div class="font-semibold text-blue-800">{{ $user->nim ?? '-' }}</div>
                <div class="text-gray-500">Jenis Kelamin</div>
                <div class="font-semibold">{{ $user->jenis_kelamin ?? '-' }}</div>
                <div class="text-gray-500">Tempat, Tanggal Lahir</div>
                <div class="font-semibold">
                    {{ $user->tempat_lahir ?? '-' }}, {{ $user->profile && $user->profile->tanggal_lahir ? \Carbon\Carbon::parse($user->profile->tanggal_lahir)->format('d M Y') : '-' }}
                </div>
                <div class="text-gray-500">Agama</div>
                <div class="font-semibold">{{ $user->agama ?? '-' }}</div>
                <div class="text-gray-500">Program Studi</div>
                <div class="font-semibold">{{ $user->program_studi ?? '-' }}</div>
                <div class="text-gray-500">Akun Email</div>
                <div class="font-semibold text-black">{{ $user->email ?? '-' }}</div>
                <div class="text-gray-500">No. Telepon</div>
                <div class="font-semibold">{{ $user->profile && $user->profile->no_hp ? $user->profile->no_hp : '-' }}</div>
                <div class="text-gray-500">Alamat</div>
                <div class="font-semibold">{{ $user->profile && $user->profile->alamat ? $user->profile->alamat : '-' }}</div>
                <div class="text-gray-500">Angkatan</div>
                <div class="font-semibold text-blue-800">{{ $user->angkatan ?? '-' }}</div>
                <div class="text-gray-500">Kelas</div>
                <div class="font-semibold">{{ $user->jenis_kelas ?? '-' }}</div>
                <div class="text-gray-500">Status</div>
                <div class="font-semibold {{ $user->status == 'Aktif' ? 'text-green-600' : 'text-red-600' }}">{{ $user->status ?? '-' }}</div>
            </div>
            <div class="flex gap-2 mt-6 flex-wrap">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold">Dashboard</a>
                <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white font-semibold">Edit Profil</a>
                <a href="{{ route('password.request') }}" class="px-4 py-2 rounded bg-yellow-500 hover:bg-yellow-600 text-white font-semibold">Ganti Password</a>
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin logout?');" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white font-semibold">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
