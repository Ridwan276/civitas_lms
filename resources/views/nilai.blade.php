@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold flex items-center gap-2 text-blue-700">
            <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5zm0 7v-6m0 0l-9-5m9 5l9-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Nilai
        </h1>
        <div class="text-sm text-gray-500">{{ now()->format('d M Y, H:i:s') }} WIB</div>
    </div>
    <div class="flex items-center mb-6">
        <a href="{{ route('dashboard') }}" class="flex items-center text-blue-700 hover:text-blue-900 font-semibold">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
    </div>
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-4 mb-6 flex items-center gap-6">
        <div>
            <div class="text-xs text-gray-500">Periode</div>
            <select class="mt-1 rounded-md border-gray-300 focus:border-blue-400 focus:ring-blue-400">
                <option>2024/2025 Genap</option>
                <option>2024/2025 Ganjil</option>
            </select>
        </div>
        <div class="ml-auto flex gap-4">
            <div class="bg-white rounded-lg shadow px-4 py-2 text-center">
                <div class="text-xs text-gray-500">IPK Semester</div>
                <div class="text-lg font-bold text-blue-700">3.85</div>
            </div>
            <div class="bg-white rounded-lg shadow px-4 py-2 text-center">
                <div class="text-xs text-gray-500">Total SKS</div>
                <div class="text-lg font-bold text-blue-700">24</div>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-blue-100">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-blue-700">Mata Kuliah</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold text-blue-700">Kelas</th>
                    <th class="px-4 py-2 text-center text-xs font-semibold text-blue-700">Nilai Angka</th>
                    <th class="px-4 py-2 text-center text-xs font-semibold text-blue-700">Nilai Huruf</th>
                    <th class="px-4 py-2 text-center text-xs font-semibold text-blue-700">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-4 py-2">Sistem Kontrol</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">90</td>
                    <td class="px-4 py-2 text-center">A</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2">Machine Learning</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">85</td>
                    <td class="px-4 py-2 text-center">A-</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr>
                    <td class="px-4 py-2">Desain dan Pemrograman Berorientasi Objek</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">78</td>
                    <td class="px-4 py-2 text-center">B+</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2">Komputer dan Masyarakat</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">80</td>
                    <td class="px-4 py-2 text-center">A-</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr>
                    <td class="px-4 py-2">Bahasa Inggris Lanjutan</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">88</td>
                    <td class="px-4 py-2 text-center">A</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr class="bg-gray-50">
                    <td class="px-4 py-2">Mobile Computing</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">82</td>
                    <td class="px-4 py-2 text-center">A-</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
                <tr>
                    <td class="px-4 py-2">Komputer Grafik</td>
                    <td class="px-4 py-2">Reguler BM2305A</td>
                    <td class="px-4 py-2 text-center">75</td>
                    <td class="px-4 py-2 text-center">B</td>
                    <td class="px-4 py-2 text-center"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Lulus</span></td>
                </tr>
            </tbody>
        </table>
        <!-- Jika data kosong -->
        <!--
        <div class="p-8 text-center text-gray-400">
            <svg class="mx-auto w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2a4 4 0 0 1 8 0v2m-4-4V7a4 4 0 1 1 8 0v6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Belum ada nilai untuk periode ini.
        </div>
        -->
    </div>
</div>
@endsection 