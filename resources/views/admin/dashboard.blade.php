@extends('layouts.app')
@section('content')
<div x-data="{ sidebarOpen: true }" class="flex min-h-screen">
    <!-- Sidebar -->
    <aside x-show="sidebarOpen" class="w-60 bg-blue-700 text-white flex flex-col py-8 px-4 min-h-screen relative transition-all duration-300" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-ml-60" x-transition:enter-end="ml-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="ml-0" x-transition:leave-end="-ml-60" style="z-index: 50;">
        <!-- Tombol X -->
        <button @click="sidebarOpen = false" class="absolute top-2 right-2 text-white hover:text-red-400 text-2xl font-bold focus:outline-none">&times;</button>
        <div class="mb-8 flex flex-col items-center">
            {{-- <img src="/logo.png" alt="Logo" class="w-16 h-16 mb-2"> --}}
            <span class="font-bold text-lg">Admin Panel</span>
        </div>
        <nav class="flex-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800' : '' }}">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('users.index') }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 21a8.25 8.25 0 1115 0v.75A2.25 2.25 0 0117.25 24h-10.5A2.25 2.25 0 014.5 21.75V21z"/></svg>
                User
            </a>
            <a href="{{ route('users.index', ['role' => 'dosen']) }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25c-4.97 0-9-1.12-9-2.5m18 0c0 1.38-4.03 2.5-9 2.5m9-2.5c0-1.38-4.03-2.5-9-2.5S3 10.37 3 11.75m18 0V6.75M3 11.75V6.75m0 0L12 3l9 3.75"/></svg>
                Dosen
            </a>
            <a href="{{ route('users.index', ['role' => 'mahasiswa']) }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5"/></svg>
                Mahasiswa
            </a>
            <a href="{{ route('kelas.index') }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17.25V21h4.5v-3.75m-4.5 0V10.5m0 0V6.75A2.25 2.25 0 0112 4.5h0a2.25 2.25 0 012.25 2.25v3.75m-4.5 0h4.5"/></svg>
                Kelas
            </a>
            <a href="{{ route('materials.index') }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5"/></svg>
                Materi
            </a>
            <a href="{{ route('tugas.index') }}" class="flex items-center mb-4 px-3 py-2 rounded hover:bg-blue-800">
                <svg class="w-7 h-7 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z"/></svg>
                Tugas
            </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center px-3 py-2 rounded bg-blue-900 hover:bg-blue-800 text-white font-semibold">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1"/></svg>
                Logout
            </button>
        </form>
    </aside>
    <!-- Main Content -->
    <div class="flex-1 bg-gray-50 relative">
        <!-- Tombol buka sidebar -->
        <button @click="sidebarOpen = true" x-show="!sidebarOpen" class="fixed top-4 left-4 z-40 bg-blue-700 text-white p-2 rounded-full shadow-lg focus:outline-none" style="display: none;">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="max-w-6xl mx-auto mt-10">
            <div class="bg-white rounded-xl shadow p-8 mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                    <h2 class="text-2xl font-bold mb-2 md:mb-0">Dashboard Admin</h2>
                    <div class="text-right text-gray-600">Selamat datang, <span class="font-semibold text-blue-700">{{ $user->name }}</span></div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-8">
                    <a href="{{ route('users.index') }}" class="block">
                        <div class="bg-blue-50 rounded-lg p-4 flex flex-col items-center hover:bg-blue-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-blue-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 21a8.25 8.25 0 1115 0v.75A2.25 2.25 0 0117.25 24h-10.5A2.25 2.25 0 014.5 21.75V21z" /></svg>
                            <div class="font-bold text-lg">User</div>
                            <div class="text-2xl">{{ $totalUser }}</div>
                        </div>
                    </a>
                    <a href="{{ route('users.index', ['role' => 'dosen']) }}" class="block">
                        <div class="bg-purple-50 rounded-lg p-4 flex flex-col items-center hover:bg-purple-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-purple-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25c-4.97 0-9-1.12-9-2.5m18 0c0 1.38-4.03 2.5-9 2.5m9-2.5c0-1.38-4.03-2.5-9-2.5S3 10.37 3 11.75m18 0V6.75M3 11.75V6.75m0 0L12 3l9 3.75" /></svg>
                            <div class="font-bold text-lg">Dosen</div>
                            <div class="text-2xl">{{ $totalDosen }}</div>
                        </div>
                    </a>
                    <a href="{{ route('users.index', ['role' => 'mahasiswa']) }}" class="block">
                        <div class="bg-green-50 rounded-lg p-4 flex flex-col items-center hover:bg-green-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-green-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5" /></svg>
                            <div class="font-bold text-lg">Mahasiswa</div>
                            <div class="text-2xl">{{ $totalMahasiswa }}</div>
                        </div>
                    </a>
                    <a href="{{ route('kelas.index') }}" class="block">
                        <div class="bg-yellow-50 rounded-lg p-4 flex flex-col items-center hover:bg-yellow-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-yellow-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17.25V21h4.5v-3.75m-4.5 0V10.5m0 0V6.75A2.25 2.25 0 0112 4.5h0a2.25 2.25 0 012.25 2.25v3.75m-4.5 0h4.5" /></svg>
                            <div class="font-bold text-lg">Kelas</div>
                            <div class="text-2xl">{{ $totalKelas }}</div>
                        </div>
                    </a>
                    <a href="{{ route('materials.index') }}" class="block">
                        <div class="bg-teal-50 rounded-lg p-4 flex flex-col items-center hover:bg-teal-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-teal-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5" /></svg>
                            <div class="font-bold text-lg">Materi</div>
                            <div class="text-2xl">{{ $totalMateri }}</div>
                        </div>
                    </a>
                    <a href="{{ route('tugas.index') }}" class="block">
                        <div class="bg-pink-50 rounded-lg p-4 flex flex-col items-center hover:bg-pink-100 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-pink-600 mb-2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z" /></svg>
                            <div class="font-bold text-lg">Tugas</div>
                            <div class="text-2xl">{{ $totalTugas }}</div>
                        </div>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <a href="{{ route('users.index') }}" class="group bg-blue-100 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                            <!-- User Group Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a4 4 0 10-8 0 4 4 0 008 0z" />
                            </svg>
                        </span>
                        <div class="font-bold text-lg text-gray-800 mb-1">Manajemen User</div>
                        <div class="text-sm text-gray-500 text-center">Kelola user, dosen, mahasiswa</div>
                    </a>
                    <div class="group bg-green-100 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-green-200 focus:outline-none focus:ring-2 focus:ring-green-400">
                        <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                            <!-- Cog Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-green-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 3c.41-1.13 2.09-1.13 2.5 0a1.5 1.5 0 002.12.88c1.04-.6 2.3.66 1.7 1.7a1.5 1.5 0 00.88 2.12c1.13.41 1.13 2.09 0 2.5a1.5 1.5 0 00-.88 2.12c.6 1.04-.66 2.3-1.7 1.7a1.5 1.5 0 00-2.12.88c-.41 1.13-2.09 1.13-2.5 0a1.5 1.5 0 00-2.12-.88c-1.04.6-2.3-.66-1.7-1.7a1.5 1.5 0 00-.88-2.12c-1.13-.41-1.13-2.09 0-2.5a1.5 1.5 0 00.88-2.12c-.6-1.04.66-2.3 1.7-1.7a1.5 1.5 0 002.12-.88z" />
                            </svg>
                        </span>
                        <div class="font-bold text-lg text-gray-800 mb-1">Manajemen Sistem</div>
                        <div class="text-sm text-gray-500 text-center">Pengaturan aplikasi dan data master</div>
                    </div>
                    <div class="group bg-yellow-100 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-yellow-200 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                            <!-- ChartBar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-yellow-600">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17.25V21h3.75v-3.75H3zm6.75-6.75V21h3.75V10.5h-3.75zm6.75 3.75V21H21v-6.75h-3.75z" />
                            </svg>
                        </span>
                        <div class="font-bold text-lg text-gray-800 mb-1">Statistik</div>
                        <div class="text-sm text-gray-500 text-center">Lihat statistik sistem</div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="text-lg font-bold mb-2 text-blue-700 flex items-center"><svg class="w-6 h-6 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a2 2 0 100-4 2 2 0 000 4zM8.7 9L18.7 3"/></svg> Pengumuman Terbaru</h3>
                        <ul class="divide-y divide-gray-200">
                            <li class="py-2">
                                <div class="font-semibold">INFO BATAS PEMBAYARAN UAS SEMESTER GENAP 2024-2025</div>
                                <div class="text-xs text-gray-500">26 Juni 2025</div>
                                <div class="text-sm text-gray-600">Batas pembayaran UAS semester genap adalah tanggal 30 Juni 2025. Pembayaran dapat dilakukan melalui bank atau online payment.</div>
                            </li>
                            <li class="py-2">
                                <div class="font-semibold">INFO PELAKSANAAN UAS SEMESTER GENAP 2024-2025</div>
                                <div class="text-xs text-gray-500">26 Juni 2025</div>
                                <div class="text-sm text-gray-600">Pelaksanaan UAS semester genap dimulai 1 Juli 2025. Jadwal lengkap dapat dilihat di menu Jadwal Kuliah.</div>
                            </li>
                            <li class="py-2">
                                <div class="font-semibold">PENGUMUMAN LIBUR SEMESTER</div>
                                <div class="text-xs text-gray-500">25 Juni 2025</div>
                                <div class="text-sm text-gray-600">Libur semester akan dimulai tanggal 15 Juli 2025. Selamat berlibur dan jaga kesehatan!</div>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col items-center justify-center">
                        <h3 class="text-lg font-bold mb-4 text-green-700 flex items-center"><svg class="w-6 h-6 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Grafik Statistik (Dummy)</h3>
                        <img src="https://quickchart.io/chart?c={type:'bar',data:{labels:['User','Dosen','Mahasiswa','Kelas','Materi','Tugas'],datasets:[{label:'Jumlah',data:[{{ $totalUser }},{{ $totalDosen }},{{ $totalMahasiswa }},{{ $totalKelas }},{{ $totalMateri }},{{ $totalTugas }}]}]}}" alt="Statistik" class="w-full max-w-xs mx-auto">
                        <div class="text-xs text-gray-400 mt-2">* Grafik hanya ilustrasi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
