@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-8">
    <div class="bg-white rounded-xl shadow p-8 mb-8">
        <h1 class="text-2xl font-bold text-blue-700 mb-2">Input & Kelola Nilai</h1>
        <p class="text-gray-600 mb-4">Fitur untuk memberi dan mengedit nilai mahasiswa. (Contoh tampilan, integrasi database bisa ditambah nanti)</p>
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left font-bold">Nama Mahasiswa</th>
                    <th class="px-4 py-2 text-left font-bold">Mata Kuliah</th>
                    <th class="px-4 py-2 text-center font-bold">Nilai</th>
                    <th class="px-4 py-2 text-center font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2">Ridwan</td>
                    <td class="px-4 py-2">Sistem Kontrol</td>
                    <td class="px-4 py-2 text-center">90</td>
                    <td class="px-4 py-2 text-center"><button class="bg-blue-500 text-white px-3 py-1 rounded">Edit</button></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2">Ayu</td>
                    <td class="px-4 py-2">Machine Learning</td>
                    <td class="px-4 py-2 text-center">85</td>
                    <td class="px-4 py-2 text-center"><button class="bg-blue-500 text-white px-3 py-1 rounded">Edit</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection 