@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <div class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-bold mb-2">Dashboard Mahasiswa</h2>
        <div class="mb-6 text-right">
            Selamat datang, {{ $user->name }}
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 rounded-lg p-4">
                <div class="font-semibold">Kelas Saya</div>
                <div class="text-sm text-gray-500">Lihat kelas yang Anda ikuti</div>
            </div>
            <div class="bg-green-50 rounded-lg p-4">
                <div class="font-semibold">Tugas & Materi</div>
                <div class="text-sm text-gray-500">Akses tugas dan materi pembelajaran</div>
            </div>
        </div>
    </div>
    {{-- List materi untuk mahasiswa --}}
    {{-- Dihapus sementara sesuai permintaan --}}
</div>
@endsection 