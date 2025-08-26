@extends('layouts.app')

@section('content')
<div class="relative">
    <!-- Hero Section -->
    <div class="relative h-64 md:h-80 w-full overflow-hidden rounded-xl shadow mb-8">
        <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80"
             alt="Perpustakaan" class="absolute inset-0 w-full h-full object-cover object-center brightness-75 blur-[1px]" />
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/70 to-blue-500/40"></div>
        <div class="relative z-10 flex flex-col items-start justify-center h-full px-8">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg mb-2">Perpustakaan</h1>
            <p class="text-lg md:text-2xl text-blue-100 font-medium mb-4">Pusat Informasi & Koleksi Digital Civitas</p>
            <a href="#koleksi" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow transition">Lihat Koleksi</a>
        </div>
    </div>

    <!-- Fitur Pencarian & Statistik -->
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="{{ route('dashboard') }}" class="flex items-center text-blue-700 hover:text-blue-900 font-semibold">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
        </div>
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg p-4 mb-6 flex flex-col md:flex-row md:items-center gap-4">
            <div class="flex-1 flex gap-2">
                <input type="text" placeholder="Cari judul, penulis, atau ISBN..." class="w-full rounded-md border-gray-300 focus:border-blue-400 focus:ring-blue-400 px-3 py-2 text-sm" />
                <select class="rounded-md border-gray-300 focus:border-blue-400 focus:ring-blue-400 text-sm">
                    <option>Kategori</option>
                    <option>Teknologi</option>
                    <option>Bisnis</option>
                    <option>Sastra</option>
                    <option>Umum</option>
                </select>
            </div>
            <div class="flex gap-2">
                <span class="bg-white rounded-lg shadow px-4 py-2 text-center">
                    <div class="text-xs text-gray-500">Total Buku</div>
                    <div class="text-lg font-bold text-blue-700">1280</div>
                </span>
                <span class="bg-white rounded-lg shadow px-4 py-2 text-center">
                    <div class="text-xs text-gray-500">Dipinjam</div>
                    <div class="text-lg font-bold text-blue-700">56</div>
                </span>
            </div>
        </div>

        <!-- Buku Populer -->
        <div class="mb-6">
            <h2 class="font-semibold text-blue-700 mb-2 flex items-center gap-2" id="koleksi">
                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 17.75L18.2 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.44 4.73L5.8 21z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Buku Populer
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">Clean Code</div>
                        <div class="text-xs text-gray-500">Robert C. Martin • 2008</div>
                        <span class="inline-block mt-1 bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Tersedia</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1524985069026-dd778a71c7b4?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">Atomic Habits</div>
                        <div class="text-xs text-gray-500">James Clear • 2018</div>
                        <span class="inline-block mt-1 bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Dipinjam</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">The Pragmatic Programmer</div>
                        <div class="text-xs text-gray-500">Andrew Hunt • 1999</div>
                        <span class="inline-block mt-1 bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Tersedia</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Koleksi Buku -->
        <div>
            <h2 class="font-semibold text-blue-700 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 19h16M4 15h16M4 11h16M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Koleksi Buku
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">Design Patterns</div>
                        <div class="text-xs text-gray-500">Erich Gamma • 1994</div>
                        <span class="inline-block mt-1 bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Tersedia</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">Deep Work</div>
                        <div class="text-xs text-gray-500">Cal Newport • 2016</div>
                        <span class="inline-block mt-1 bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Dipinjam</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow p-4 flex gap-4 items-center border border-blue-100 hover:shadow-lg transition">
                    <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=facearea&w=80&h=110&q=80" alt="cover" class="w-16 h-24 object-cover rounded-md border" />
                    <div>
                        <div class="font-semibold text-gray-800">Thinking, Fast and Slow</div>
                        <div class="text-xs text-gray-500">Daniel Kahneman • 2011</div>
                        <span class="inline-block mt-1 bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Tersedia</span>
                    </div>
                </div>
            </div>
            <!-- Jika koleksi kosong -->
            <!--
            <div class="text-center text-gray-400 py-12">
                <svg class="mx-auto w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 17v-2a4 4 0 0 1 8 0v2m-4-4V7a4 4 0 1 1 8 0v6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Belum ada koleksi buku.
            </div>
            -->
        </div>
    </div>
</div>
@endsection 