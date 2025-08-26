@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('dashboard') }}" class="flex items-center text-blue-700 hover:text-blue-900 font-semibold">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
    </div>
    <h1 class="text-2xl font-bold mb-4 text-blue-700">Bantuan</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($bantuan as $item)
        <a href="{{ $item['link'] }}" target="_blank" class="group bg-white rounded-xl shadow hover:shadow-xl border border-transparent hover:border-blue-500 transition p-6 flex flex-col gap-4">
            <span class="inline-block bg-blue-100 text-blue-700 rounded-full p-3">
                @if($item['icon'] === 'video')
                    <!-- Ikon video -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0020 7.382V6.618a1 1 0 00-.447-.842L15 3.5M9 21V3.5m0 0L4.447 5.776A1 1 0 004 6.618v.764a1 1 0 00.447.842L9 10m6 11v-7m0 0l-4.553 2.276A1 1 0 0110 17.382v.764a1 1 0 00.447.842L15 21z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @elseif($item['icon'] === 'doc')
                    <!-- Ikon dokumen -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 20h9M12 4h9M4 4h16v16H4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @elseif($item['icon'] === 'faq')
                    <!-- Ikon FAQ -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 14h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8s-9-3.582-9-8 4.03-8 9-8 9 3.582 9 8z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @endif
            </span>
            <div>
                <div class="font-bold text-lg text-gray-800">{{ $item['judul'] }}</div>
                <div class="text-sm text-gray-500">{{ $item['deskripsi'] }}</div>
            </div>
            <span class="ml-auto mt-2 text-blue-500 group-hover:text-blue-700 transition">
                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 3h7v7m0 0L10 21l-7-7 11-11z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        </a>
        @endforeach
    </div>
</div>
@endsection 