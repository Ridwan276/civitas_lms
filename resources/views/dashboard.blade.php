<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Universitas YATSI Madani</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        .sidebar-collapsed {
            width: 70px !important;
        }
        .sidebar-expanded {
            width: 250px !important;
        }
        .sidebar {
            transition: width 0.3s cubic-bezier(.4,0,.2,1);
        }
        .sidebar a.active {
            background: linear-gradient(90deg, #2563eb 0%, #1e40af 100%);
            color: #fff !important;
        }
        .sidebar a {
            transition: background 0.2s, color 0.2s;
        }
        .card {
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .card:hover {
            box-shadow: 0 8px 24px rgba(37,99,235,0.12);
            transform: translateY(-2px) scale(1.01);
        }
        .skeleton {
            background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
            background-size: 200% 100%;
            animation: skeleton-loading 1.2s infinite linear;
        }
        @keyframes skeleton-loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Responsive adjustments for main content based on sidebar state */
        .main-content-expanded {
            margin-left: 250px;
        }
        .main-content-collapsed {
            margin-left: 70px;
        }
        /* Mobile specific margin reset */
        @media (max-width: 1023px) {
            .main-content-expanded, .main-content-collapsed {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
<div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed z-30 inset-y-0 left-0 w-3/4 max-w-xs md:w-64 bg-blue-900 text-white transform transition-transform duration-200 ease-in-out">
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between px-4 py-3">
                <span class="font-bold text-lg">Menu</span>
                <button @click="sidebarOpen = false" class="text-white text-3xl leading-none focus:outline-none">&times;</button>
            </div>
            <nav class="flex-1 mt-6 space-y-1">
                <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('dashboard') ? 'active' : '' }}" aria-current="page">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('profile') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil Mahasiswa</span>
                </a>
                <a href="{{ route('jadwal') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('jadwal') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Jadwal Kuliah</span>
                </a>
                <a href="{{ route('nilai') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('nilai') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Nilai Akademik</span>
                </a>
                <a href="{{ route('pengumuman') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('pengumuman') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a2 2 0 100-4 2 2 0 000 4zM8.7 9L18.7 3"/></svg>
                    <span>Pengumuman</span>
                </a>
                <a href="{{ route('perpustakaan') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('perpustakaan') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    <span>Perpustakaan Digital</span>
                </a>
                <a href="{{ route('bantuan') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('bantuan') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9.247a3.75 3.75 0 100-7.494 3.75 3.75 0 000 7.494zM10.272 13.929a6 6 0 00-6.024 0l-1.077 3.018a1 1 0 00-.09.395l.409 3.064a1 1 0 00.999.884h13.916a1 1 0 00.999-.884l.409-3.064a1 1 0 00-.09-.395l-1.077-3.018a6 6 0 00-6.024 0z"/></svg>
                    <span>Bantuan</span>
                </a>
                <a href="{{ route('mahasiswa.tugas.index') }}" @click="sidebarOpen = false" class="flex items-center px-4 py-3 space-x-3 hover:bg-blue-800 {{ request()->routeIs('mahasiswa.tugas.index') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z"/></svg>
                    <span>Tugas</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" @click="sidebarOpen = false" class="flex items-center w-full px-4 py-3 space-x-3 text-red-400 hover:bg-red-100 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
            <div class="mt-auto p-4 text-xs text-blue-200 text-center">
                &copy; {{ date('Y') }} Muhamad Ridwan
            </div>
        </div>
    </aside>
    <!-- Overlay for all screen -->
    <div x-show="sidebarOpen" class="fixed inset-0 bg-black bg-opacity-40 z-20" @click="sidebarOpen = false"></div>
    <!-- Main content -->
    <div class="flex-1 flex flex-col min-h-screen transition-all duration-300">
        <header class="sticky top-0 z-20 bg-white shadow flex items-center justify-between px-4 py-3 md:px-6 md:py-4">
            <button @click="sidebarOpen = true" class="text-blue-900 focus:outline-none mr-2">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex items-center space-x-3 md:space-x-4">
                <!-- Notifikasi -->
                <div x-data="{ openNotif: false, notifs: [
                    { pesan: 'Pengumuman baru: UAS dimulai 1 Juli', waktu: '1 jam lalu' },
                    { pesan: 'Nilai sudah diupdate', waktu: '2 hari lalu' },
                    { pesan: 'Jadwal kelas berubah', waktu: '3 hari lalu' }
                ] }" class="relative">
                    <button @click="openNotif = !openNotif" class="relative text-gray-600 hover:text-blue-700 focus:outline-none" aria-label="Notifikasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-3 3H9a3 3 0 01-3-3v-1m6-10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span x-show="notifs.length > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5" x-text="notifs.length"></span>
                    </button>
                    <!-- Dropdown Notifikasi -->
                    <div x-show="openNotif" @click.away="openNotif = false" class="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-lg z-50">
                        <div class="p-4 border-b font-semibold text-blue-700">Notifikasi</div>
                        <ul>
                            <template x-for="notif in notifs" :key="notif.pesan">
                                <li class="px-4 py-2 border-b last:border-b-0 text-sm text-gray-700">
                                    <div x-text="notif.pesan"></div>
                                    <div class="text-xs text-gray-400" x-text="notif.waktu"></div>
                                </li>
                            </template>
                            <li x-show="notifs.length === 0" class="px-4 py-4 text-center text-gray-400">Tidak ada notifikasi.</li>
                        </ul>
                    </div>
                </div>
                <!-- Avatar Mahasiswa -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                        <img src="https://png.pngtree.com/png-vector/20190710/ourlarge/pngtree-user-vector-avatar-png-image_1541962.jpg" alt="Avatar Mahasiswa" class="w-9 h-9 md:w-10 md:h-10 rounded-full border-2 border-blue-200">
                        <span class="hidden md:block font-medium text-gray-700">Ridwan</span>
                    </button>
                    <!-- Dropdown user -->
                </div>
            </div>
        </header>
        <main class="flex-1 p-4 md:p-8">
            <div class="max-w-6xl mx-auto py-8 px-4">
                <!-- Welcome Card -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white rounded-xl shadow-lg p-8 mb-8 flex flex-col md:flex-row justify-between items-center">
                    <div>
                        <h2 class="text-3xl font-bold mb-2">Selamat Datang Di Akamsi //Akademik Dan Sistem Informasi</h2>
                        <p class="text-blue-100">Semangat belajar dan raih prestasi terbaikmu di Universitas YATSI Madani.</p>
                    </div>
                    <svg class="w-20 h-20 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>

                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-xs text-gray-500 mb-1">IPK Terakhir</div>
                        <div class="text-2xl font-bold text-blue-700">3.85</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-xs text-gray-500 mb-1">SKS Ditempuh</div>
                        <div class="text-2xl font-bold text-blue-700">80</div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 text-center">
                        <div class="text-xs text-gray-500 mb-1">Semester</div>
                        <div class="text-2xl font-bold text-blue-700">8</div>
                    </div>
                </div>

                <!-- Grid Fitur Dashboard -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                    <!-- Jadwal Kuliah Hari Ini -->
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col">
                        <h3 class="text-lg font-bold text-blue-700 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Jadwal Kuliah Hari Ini
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center gap-4 p-3 rounded-lg bg-blue-50 border border-blue-100 shadow-sm">
                                <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-200 text-blue-700 font-bold text-xl">18:20</div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-gray-800">Sistem Kontrol</div>
                                    <div class="text-xs text-gray-500">TR.101 • FADHLI LUTHFIANSYAH S.Tr., M.T.I.</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 p-3 rounded-lg bg-blue-50 border border-blue-100 shadow-sm">
                                <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-200 text-blue-700 font-bold text-xl">20:00</div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-gray-800">Machine Learning</div>
                                    <div class="text-xs text-gray-500">TR.101 • DEWI YULIANA S.Kom., M.TI.</div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('jadwal') }}" class="block text-center text-blue-600 hover:underline mt-4">Lihat Semua Jadwal &rarr;</a>
                    </div>
                    <!-- Pengumuman Terbaru -->
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col">
                        <h3 class="text-lg font-bold text-blue-700 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a2 2 0 100-4 2 2 0 000 4zM8.7 9L18.7 3"/></svg>
                            Pengumuman Terbaru
                        </h3>
                        <div class="space-y-3 max-h-64 overflow-y-auto pr-2">
                            @foreach(array_slice($pengumuman_terbaru, 0, 3) as $item)
                                <div class="p-3 rounded-lg border border-gray-100 bg-gray-50">
                                    <div class="font-semibold text-gray-800">{{ $item['judul'] }}</div>
                                    <div class="text-xs text-gray-400 mb-1">{{ $item['tanggal'] }}</div>
                                    <div class="text-sm text-gray-600">{{ $item['isi'] }}</div>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('pengumuman') }}" class="mt-4 text-blue-600 hover:text-blue-800 text-sm font-medium text-center">Lihat Semua Pengumuman →</a>
                    </div>
                    <!-- Nilai Terbaru -->
                    <div class="bg-white rounded-xl shadow p-6 flex flex-col">
                        <h3 class="text-lg font-bold text-blue-700 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Nilai Terbaru
                        </h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 rounded-lg bg-green-50 border border-green-100 shadow-sm">
                                <div>
                                    <div class="font-semibold text-gray-800">Sistem Kontrol</div>
                                    <div class="text-xs text-gray-500">Genap 2024/2025 • 3 SKS</div>
                                </div>
                                <span class="bg-green-200 text-green-800 px-3 py-1 rounded-full font-bold">A</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-green-50 border border-green-100 shadow-sm">
                                <div>
                                    <div class="font-semibold text-gray-800">Machine Learning</div>
                                    <div class="text-xs text-gray-500">Genap 2024/2025 • 3 SKS</div>
                                </div>
                                <span class="bg-blue-200 text-blue-800 px-3 py-1 rounded-full font-bold">A-</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-green-50 border border-green-100 shadow-sm">
                                <div>
                                    <div class="font-semibold text-gray-800">Desain dan Pemrograman Berorientasi Objek</div>
                                    <div class="text-xs text-gray-500">Genap 2024/2025 • 3 SKS</div>
                                </div>
                                <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded-full font-bold">B+</span>
                            </div>
                        </div>
                        <a href="{{ route('nilai') }}" class="block text-center text-blue-600 hover:underline mt-4">Lihat Semua Nilai &rarr;</a>
                    </div>
                </div>
            </div>
        </main>
        <footer class="p-4 mt-8 text-center text-gray-600 text-sm border-t border-gray-200">
            &copy; {{ date('Y') }} Muhamad Ridwan . Hak Cipta Dilindungi.
        </footer>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.animate-fade-in').forEach(function(el, i) {
            el.style.opacity = 0;
            setTimeout(function() {
                el.style.transition = 'opacity 0.7s cubic-bezier(.4,0,.2,1)';
                el.style.opacity = 1;
            }, 200 + i * 120);
        });
    });
</script>
</body>
</html>