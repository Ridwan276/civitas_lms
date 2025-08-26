@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-8">
    <div class="bg-white rounded-xl shadow p-8 mb-8">
        <h1 class="text-2xl font-bold text-purple-700 mb-2">Buat & Kelola Kuis</h1>
        <p class="text-gray-600 mb-4">Fitur untuk membuat dan mengelola kuis. (Contoh tampilan, integrasi database bisa ditambah nanti)</p>
        <form class="mb-4">
            <input type="text" placeholder="Judul Kuis" class="border rounded px-3 py-2 w-full mb-2">
            <textarea placeholder="Soal Kuis" class="border rounded px-3 py-2 w-full mb-2"></textarea>
            <button class="bg-purple-500 text-white px-4 py-2 rounded">Buat Kuis</button>
        </form>
        <div class="mt-4">
            <h2 class="font-bold mb-2">Daftar Kuis</h2>
            <ul class="list-disc pl-5">
                <li>Kuis 1 <button class="text-red-500 ml-2">Hapus</button></li>
                <li>Kuis 2 <button class="text-red-500 ml-2">Hapus</button></li>
            </ul>
        </div>
    </div>
</div>
@endsection 