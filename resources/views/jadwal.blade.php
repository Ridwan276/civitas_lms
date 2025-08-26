@extends('layouts.app')
@section('content')
<div class="max-w-5xl mx-auto mt-8" x-data="{ periode: '2024/2025 Genap' }">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Kelas</h1>
        <div class="flex items-center gap-4 mt-2">
            <span id="kelas-time" class="text-sm text-gray-500"></span>
            <div class="flex items-center gap-1">
                <span class="text-xl font-bold text-blue-700">civitas</span>
                <span class="text-xs font-bold text-gray-700">LMS</span>
            </div>
        </div>
    </div>
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:underline flex items-center mr-2">
            <svg class="w-5 h-5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
        <span class="mx-2">/</span>
        <span class="text-blue-700 font-semibold">Kelas</span>
    </nav>
    <!-- Filter Periode -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
        <div>
            <label for="periode" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
            <select id="periode" x-model="periode" class="border border-blue-300 rounded px-3 py-2 focus:ring focus:ring-blue-200 focus:border-blue-500">
                <option>2024/2025 Genap</option>
                <option>2024/2025 Ganjil</option>
                <option>2023/2024 Genap</option>
                <option>2023/2024 Ganjil</option>
            </select>
        </div>
    </div>
    </div>
    <!-- Contoh Jadwal Kuliah -->
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-blue-700 mb-4 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Jadwal Kuliah Minggu Ini
        </h2>
        <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-4 py-2 text-left font-bold">Mata Kuliah</th>
                        <th class="px-4 py-2 text-left font-bold">Kelas</th>
                        <th class="px-4 py-2 text-left font-bold">Jadwal</th>
                        <th class="px-4 py-2 text-left font-bold">Pengajar</th>
                        <th class="px-4 py-2 text-left font-bold">Ketidakhadiran</th>
                        <th class="px-4 py-2 text-left font-bold bg-blue-100">Materi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwals as $jadwal)
                    <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                        <td class="px-4 py-2">
                            <a href="#" class="text-blue-600 hover:underline">{{ $jadwal->mata_kuliah }}</a>
                        </td>
                        <td class="px-4 py-2">{{ $jadwal->kelas }}</td>
                        <td class="px-4 py-2">{{ $jadwal->hari }}, {{ $jadwal->jam }}{{ $jadwal->ruang ? ', ' . $jadwal->ruang : '' }}</td>
                        <td class="px-4 py-2">{{ $jadwal->pengajar }}</td>
                        <td class="px-4 py-2 flex items-center gap-2">
                            {{ $jadwal->ketidakhadiran }}
                            <button class="border border-blue-500 text-blue-500 rounded px-2 py-1 hover:bg-blue-50">
                                <i class="fa fa-camera"></i>
                            </button>
                            <button class="border border-blue-500 text-blue-500 rounded px-2 py-1 hover:bg-blue-50">
                                <i class="fa fa-calendar"></i>
                            </button>
                        </td>
                        <td class="px-4 py-2">
                            @if($materiDosen->count() > 0)
                                <ul class="space-y-1">
                                    @foreach($materiDosen as $materi)
                                        <li class="flex items-center gap-2">
                                            <span class="truncate max-w-xs text-sm text-gray-700">{{ $materi->title }}</span>
                                            <a href="{{ route('materials.download', $materi->id) }}" class="flex items-center gap-1 bg-green-100 text-green-700 hover:bg-green-500 hover:text-white transition px-2 py-1 rounded text-xs shadow-sm" title="Download materi">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 4v12" /></svg>
                                                <span>Download</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="inline-block bg-gray-200 text-gray-500 px-2 py-1 rounded text-xs">Belum ada materi</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
// Waktu real-time di header
function updateKelasTime() {
    const el = document.getElementById('kelas-time');
    if (!el) return;
    const now = new Date();
    const bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const tgl = `${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}, ${now.toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit', second:'2-digit'})} WIB`;
    el.textContent = tgl;
}
setInterval(updateKelasTime, 1000);
updateKelasTime();
</script>
@endsection 