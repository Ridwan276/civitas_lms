<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Civitas LMS')</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <style>
            .sidebar-collapsed { width: 70px !important; }
            .sidebar-expanded { width: 250px !important; }
            .sidebar { transition: width 0.3s cubic-bezier(.4,0,.2,1); }
            .sidebar a.active { background: linear-gradient(90deg, #2563eb 0%, #1e40af 100%); color: #fff !important; }
            .sidebar a { transition: background 0.2s, color 0.2s; }
            .card { transition: box-shadow 0.2s, transform 0.2s; }
            .card:hover { box-shadow: 0 8px 24px rgba(37,99,235,0.12); transform: translateY(-2px) scale(1.01); }
            .skeleton { background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%); background-size: 200% 100%; animation: skeleton-loading 1.2s infinite linear; }
            @keyframes skeleton-loading { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
            .main-content-expanded { margin-left: 250px; }
            .main-content-collapsed { margin-left: 70px; }
            @media (max-width: 1023px) { .main-content-expanded, .main-content-collapsed { margin-left: 0 !important; } }
        </style>
    </head>
    <body class="bg-gray-100 min-h-screen">
        <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">
            @php $user = Auth::user(); @endphp
            @if($user && $user->role === 'dosen')
                <!-- Sidebar khusus dosen -->
                <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'" class="fixed md:static z-30 inset-y-0 left-0 w-64 bg-blue-900 flex flex-col items-center py-10 space-y-8 shadow-lg rounded-r-3xl transition-all duration-300 transform md:translate-x-0">
                    <a href="{{ route('dosen.kelas.index') }}" class="group flex flex-col items-center text-white hover:bg-blue-800 hover:text-yellow-300 w-16 md:w-40 py-4 rounded-xl transition-all duration-200 {{ request()->routeIs('dosen.kelas.*') ? 'bg-blue-800 text-yellow-300' : '' }}">
                        <span class="mb-1">
                            <!-- AcademicCap Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 md:w-10 md:h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25c-4.97 0-9-1.12-9-2.5m18 0c0 1.38-4.03 2.5-9 2.5m9-2.5c0-1.38-4.03-2.5-9-2.5S3 10.37 3 11.75m18 0V6.75M3 11.75V6.75m0 0L12 3l9 3.75" />
                            </svg>
                        </span>
                        <span class="text-xs md:text-base font-semibold">Kelas</span>
                    </a>
                    <a href="{{ route('dosen.materials.index') }}" class="group flex flex-col items-center text-white hover:bg-blue-800 hover:text-green-300 w-16 md:w-40 py-4 rounded-xl transition-all duration-200 {{ request()->routeIs('dosen.materials.*') ? 'bg-blue-800 text-green-300' : '' }}">
                        <span class="mb-1">
                            <!-- BookOpen Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 md:w-10 md:h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5" />
                            </svg>
                        </span>
                        <span class="text-xs md:text-base font-semibold">Materi</span>
                    </a>
                    <a href="{{ route('dosen.tugas.index') }}" class="group flex flex-col items-center text-white hover:bg-blue-800 hover:text-yellow-200 w-16 md:w-40 py-4 rounded-xl transition-all duration-200 {{ request()->routeIs('dosen.tugas.*') ? 'bg-blue-800 text-yellow-200' : '' }}">
                        <span class="mb-1">
                            <!-- ClipboardDocument Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 md:w-10 md:h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z" />
                            </svg>
                        </span>
                        <span class="text-xs md:text-base font-semibold">Tugas</span>
                    </a>
                    <a href="{{ route('dosen.nilai.index') }}" class="group flex flex-col items-center text-white hover:bg-blue-800 hover:text-purple-300 w-16 md:w-40 py-4 rounded-xl transition-all duration-200 {{ request()->routeIs('dosen.nilai.*') ? 'bg-blue-800 text-purple-300' : '' }}">
                        <span class="mb-1">
                            <!-- ChartBar Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 md:w-10 md:h-10">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17.25V21h3.75v-3.75H3zm6.75-6.75V21h3.75V10.5h-3.75zm6.75 3.75V21H21v-6.75h-3.75z" />
                            </svg>
                        </span>
                        <span class="text-xs md:text-base font-semibold">Nilai</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="w-full flex flex-col items-center">
                        @csrf
                        <button type="submit" class="group flex flex-col items-center text-white hover:bg-blue-800 hover:text-red-300 w-16 md:w-40 py-4 rounded-xl transition-all duration-200 mt-4">
                            <span class="mb-1">
                                <!-- ArrowLeftOnRectangle Icon (Logout) -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 md:w-10 md:h-10">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m-6-3h12m0 0l-3-3m3 3l-3 3" />
                                </svg>
                            </span>
                            <span class="text-xs md:text-base font-semibold">Logout</span>
                        </button>
                    </form>
                    <!-- Tombol tutup sidebar (mobile) -->
                    <button @click="sidebarOpen = false" class="md:hidden absolute top-4 right-4 text-white text-2xl focus:outline-none">&times;</button>
                </aside>
            @endif
            <!-- Overlay untuk mobile -->
            <div x-show="sidebarOpen" class="fixed inset-0 bg-black bg-opacity-40 z-20 md:hidden" @click="sidebarOpen = false"></div>
            <main class="flex-1">
                <!-- Header -->
                <header class="flex items-center bg-white shadow px-4 py-3 md:px-6">
                    <!-- Tombol hamburger untuk mobile -->
                    <button @click="sidebarOpen = true" class="md:hidden text-blue-900 focus:outline-none mr-2">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <!-- ...header content... -->
                </header>
                <main class="flex-1 overflow-y-auto">
                    @yield('content')
                </main>
            </main>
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
