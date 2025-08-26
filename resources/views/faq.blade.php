@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <h1 class="text-2xl font-bold mb-4 text-blue-700">FAQ</h1>
    <ul class="space-y-6">
        <li>
            <div class="font-semibold text-gray-800">Bagaimana cara reset password?</div>
            <div class="text-sm text-gray-500">Klik "Lupa Password" di halaman login dan ikuti instruksi yang diberikan.</div>
        </li>
        <li>
            <div class="font-semibold text-gray-800">Bagaimana menghubungi admin?</div>
            <div class="text-sm text-gray-500">Email: admin@civitaslms.com</div>
        </li>
        <li>
            <div class="font-semibold text-gray-800">Bagaimana cara melihat nilai?</div>
            <div class="text-sm text-gray-500">Pilih menu <span class="font-semibold text-blue-600">Nilai</span> di sidebar untuk melihat nilai Anda.</div>
        </li>
        <li>
            <div class="font-semibold text-gray-800">Apakah bisa mengubah data profil?</div>
            <div class="text-sm text-gray-500">Ya, klik menu <span class="font-semibold text-blue-600">Profil</span> lalu pilih <span class="font-semibold text-blue-600">Edit Profil</span>.</div>
        </li>
    </ul>
</div>
@endsection 