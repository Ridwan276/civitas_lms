@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <div class="bg-white rounded-xl shadow p-8 flex flex-col md:flex-row gap-8 items-center">
        {{-- Foto Profil --}}
        <div class="flex-shrink-0 text-center">
            <img src="{{ $profile && $profile->foto ? asset('storage/' . $profile->foto) : asset('gue.jpg') }}"
                 alt="Foto Profil"
                 class="w-40 h-40 rounded-full object-cover border-4 border-blue-200 shadow mx-auto">
            <div class="mt-2">
                <input type="file" name="foto" class="block w-full text-sm text-gray-500 mt-2">
            </div>
        </div>
        {{-- Form Biodata --}}
        <div class="flex-1 w-full">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">Edit Profil</h2>
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-sm">
        @csrf
                <div>
                    <label class="text-gray-500">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', auth()->user()->nik ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">NPWP</label>
                    <input type="text" name="npwp" value="{{ old('npwp', auth()->user()->npwp ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim', auth()->user()->nim ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Jenis Kelamin</label>
                    <input type="text" name="jenis_kelamin" value="{{ old('jenis_kelamin', auth()->user()->jenis_kelamin ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', auth()->user()->tempat_lahir ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Agama</label>
                    <input type="text" name="agama" value="{{ old('agama', auth()->user()->agama ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Program Studi</label>
                    <input type="text" name="program_studi" value="{{ old('program_studi', auth()->user()->program_studi ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Akun Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">No. Telepon</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $profile->no_hp ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Alamat</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Angkatan</label>
                    <input type="text" name="angkatan" value="{{ old('angkatan', auth()->user()->angkatan ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Kelas</label>
                    <input type="text" name="jenis_kelas" value="{{ old('jenis_kelas', auth()->user()->jenis_kelas ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div>
                    <label class="text-gray-500">Status</label>
                    <input type="text" name="status" value="{{ old('status', auth()->user()->status ?? '') }}" class="w-full border rounded px-2 py-1">
                </div>
                <div class="md:col-span-2 flex gap-2 mt-6 flex-wrap">
                    <button type="submit" class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-700 text-white font-semibold">Simpan Perubahan</button>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded bg-yellow-500 hover:bg-yellow-600 text-white font-semibold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
