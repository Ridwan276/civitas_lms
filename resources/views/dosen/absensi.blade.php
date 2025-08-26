@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-8">
    <div class="bg-white rounded-xl shadow p-8 mb-8">
        <h1 class="text-2xl font-bold text-yellow-700 mb-2">Absensi Mahasiswa</h1>
        <p class="text-gray-600 mb-4">Fitur untuk absensi mahasiswa. (Contoh tampilan, integrasi database bisa ditambah nanti)</p>
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left font-bold">Nama Mahasiswa</th>
                    <th class="px-4 py-2 text-center font-bold">Status</th>
                    <th class="px-4 py-2 text-center font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2">Ridwan</td>
                    <td class="px-4 py-2 text-center">Hadir</td>
                    <td class="px-4 py-2 text-center"><button class="bg-yellow-500 text-white px-3 py-1 rounded">Ubah</button></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2">Ayu</td>
                    <td class="px-4 py-2 text-center">Tidak Hadir</td>
                    <td class="px-4 py-2 text-center"><button class="bg-yellow-500 text-white px-3 py-1 rounded">Ubah</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection 