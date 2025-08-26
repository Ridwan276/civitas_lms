@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-4 text-blue-700">Panduan LMS</h1>
    <p class="text-gray-600 mb-6">Berisi dokumentasi, langkah penggunaan, dan tips fitur Civitas LMS.</p>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-blue-600 mb-2">Cara Login</h2>
        <ol class="list-decimal ml-6 text-gray-700 mb-4">
            <li>Buka halaman login Civitas LMS.</li>
            <li>Masukkan email dan password Anda.</li>
            <li>Klik tombol <span class="font-semibold text-blue-600">Login</span>.</li>
        </ol>
        <h2 class="font-semibold text-blue-600 mb-2">Mengakses Kelas</h2>
        <ol class="list-decimal ml-6 text-gray-700 mb-4">
            <li>Pilih menu <span class="font-semibold text-blue-600">Kelas</span> di sidebar.</li>
            <li>Klik nama kelas untuk melihat detail dan materi.</li>
        </ol>
        <p class="text-gray-400 mt-6">(Panduan lengkap akan segera tersedia)</p>
    </div>
</div>
@endsection 