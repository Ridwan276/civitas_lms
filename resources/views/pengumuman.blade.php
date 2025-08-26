@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('dashboard') }}" class="flex items-center text-blue-700 hover:text-blue-900 font-semibold">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
    </div>
    <h1 class="text-2xl font-bold mb-6 flex items-center gap-2 text-blue-700">
        <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Pengumuman
    </h1>
    <div class="mb-4 flex gap-2">
        <select class="rounded-md border-gray-300 text-sm focus:border-blue-400 focus:ring-blue-400">
            <option>Semua Kategori</option>
            <option>Akademik</option>
            <option>Keuangan</option>
            <option>Umum</option>
        </select>
        <input type="text" placeholder="Cari pengumuman..." class="rounded-md border-gray-300 text-sm focus:border-blue-400 focus:ring-blue-400 px-2" />
    </div>
    <div class="space-y-4">
        @forelse($pengumuman as $item)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 flex gap-4 items-start border border-blue-100">
                <div>
                    <span class="inline-block bg-yellow-100 text-yellow-700 rounded-full p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-lg text-gray-800">{{ $item['judul'] }}</span>
                        @if(!empty($item['baru']))
                            <span class="ml-2 bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">Baru</span>
                        @endif
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $item['tanggal'] }} • {{ $item['waktu'] }}</div>
                    <div class="text-sm text-gray-700 mt-2">{{ $item['isi'] }}</div>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-400 py-12">
                <svg class="mx-auto w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2a4 4 0 0 1 8 0v2m-4-4V7a4 4 0 1 1 8 0v6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Belum ada pengumuman.
            </div>
        @endforelse
    </div>
</div>
@endsection 