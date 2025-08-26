@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-8">
    <div class="bg-white rounded-xl shadow p-8 mb-8">
        <h1 class="text-2xl font-bold text-green-700 mb-2">Upload Materi</h1>
        <p class="text-gray-600 mb-4">Fitur untuk upload dan kelola materi kuliah. (Contoh tampilan, integrasi database bisa ditambah nanti)</p>
        <form class="mb-4">
            <input type="text" placeholder="Judul Materi" class="border rounded px-3 py-2 w-full mb-2">
            <input type="file" class="border rounded px-3 py-2 w-full mb-2">
            <button class="bg-green-500 text-white px-4 py-2 rounded">Upload</button>
        </form>
        <div class="mt-4">
            <h2 class="font-bold mb-2">Materi Terupload</h2>
            <ul class="list-disc pl-5">
                <li>Materi 1.pdf <button class="text-red-500 ml-2">Hapus</button></li>
                <li>Materi 2.pptx <button class="text-red-500 ml-2">Hapus</button></li>
            </ul>
        </div>
    </div>
</div>
@endsection 