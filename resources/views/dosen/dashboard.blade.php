@extends('layouts.app')
@section('content')
<div x-data="{ menuOpen: true }">
    <div class="max-w-5xl mx-auto mt-10" x-show="menuOpen">
        <!-- Tombol X -->
        <button @click="menuOpen = false" class="absolute top-4 right-4 text-gray-500 hover:text-red-400 text-2xl font-bold focus:outline-none z-50">&times;</button>
        <div class="bg-white rounded-xl shadow p-8">
            <h2 class="text-2xl font-bold mb-2">Dashboard Dosen</h2>
            <div class="mb-6 text-right">
                Selamat datang, {{ $user->name }}
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <a href="{{ route('dosen.kelas.index') }}" class="group bg-blue-50 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                        <!-- AcademicCap Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25c-4.97 0-9-1.12-9-2.5m18 0c0 1.38-4.03 2.5-9 2.5m9-2.5c0-1.38-4.03-2.5-9-2.5S3 10.37 3 11.75m18 0V6.75M3 11.75V6.75m0 0L12 3l9 3.75" />
                        </svg>
                    </span>
                    <div class="font-bold text-lg text-gray-800 mb-1">Kelas Saya</div>
                    <div class="text-sm text-gray-500 text-center">Lihat kelas yang Anda ampu</div>
                </a>
                <a href="{{ route('dosen.materials.index') }}" class="group bg-green-50 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-green-100 focus:outline-none focus:ring-2 focus:ring-green-400">
                    <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                        <!-- BookOpen Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-green-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5" />
                        </svg>
                    </span>
                    <div class="font-bold text-lg text-gray-800 mb-1">Kelola Materi</div>
                    <div class="text-sm text-gray-500 text-center">Upload dan kelola materi pembelajaran</div>
                </a>
                <a href="{{ route('dosen.tugas.index') }}" class="group bg-yellow-50 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                        <!-- ClipboardDocument Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-yellow-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z" />
                        </svg>
                    </span>
                    <div class="font-bold text-lg text-gray-800 mb-1">Kelola Tugas</div>
                    <div class="text-sm text-gray-500 text-center">Buat dan kelola tugas untuk mahasiswa</div>
                </a>
                <a href="{{ route('dosen.nilai.index') }}" class="group bg-purple-50 border rounded-2xl p-6 flex flex-col items-center shadow transition-all duration-200 hover:shadow-xl hover:-translate-y-1 hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-purple-400">
                    <span class="mb-3 transition-transform duration-200 group-hover:scale-110">
                        <!-- ChartBar Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-purple-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17.25V21h3.75v-3.75H3zm6.75-6.75V21h3.75V10.5h-3.75zm6.75 3.75V21H21v-6.75h-3.75z" />
                        </svg>
                    </span>
                    <div class="font-bold text-lg text-gray-800 mb-1">Nilai Diberikan</div>
                    <div class="text-2xl">{{ is_countable($nilaiDiberikan) ? $nilaiDiberikan->count() : $nilaiDiberikan }}</div>
                </a>
            </div>
        </div>
        {{-- List kelas milik dosen --}}
        <div class="bg-white rounded-xl shadow p-6 mt-8">
            <h3 class="text-xl font-bold mb-4">Kelas yang Anda Ampu</h3>
            @if($kelasSaya->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($kelasSaya as $kelas)
                        <div class="flex items-center bg-blue-50 rounded-lg p-4 shadow hover:shadow-md transition">
                            <span class="mr-4">
                                <!-- AcademicCap Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-blue-600">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25c-4.97 0-9-1.12-9-2.5m18 0c0 1.38-4.03 2.5-9 2.5m9-2.5c0-1.38-4.03-2.5-9-2.5S3 10.37 3 11.75m18 0V6.75M3 11.75V6.75m0 0L12 3l9 3.75" />
                                </svg>
                            </span>
                            <div class="flex-1">
                                <div class="font-semibold text-lg">{{ $kelas->nama }}</div>
                            </div>
                            <a href="{{ route('dosen.kelas.edit', $kelas->id) }}" class="text-blue-600 hover:underline text-sm ml-2">Edit</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-gray-500">Belum ada kelas. <a href='{{ route('dosen.kelas.create') }}' class='text-blue-600 hover:underline'>Tambah kelas</a></div>
            @endif
        </div>
        {{-- List materi milik dosen --}}
        <div class="bg-white rounded-xl shadow p-6 mt-8">
            <h3 class="text-xl font-bold mb-4">Materi yang Anda Upload</h3>
            @if($materiSaya->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($materiSaya as $materi)
                        <div class="flex items-center bg-green-50 rounded-lg p-4 shadow hover:shadow-md transition">
                            <span class="mr-4">
                                <!-- BookOpen Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-green-600">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.25-1.5-6-1.5-8.25 0v10.5c2.25-1.5 6-1.5 8.25 0m0-10.5c2.25-1.5 6-1.5 8.25 0v10.5c-2.25-1.5-6-1.5-8.25 0m0-10.5v10.5" />
                                </svg>
                            </span>
                            <div class="flex-1">
                                <div class="font-semibold text-lg">{{ $materi->title }}</div>
                                <div class="text-sm text-gray-600">{{ $materi->description }}</div>
                            </div>
                            <a href="{{ route('dosen.materials.download', $materi->id) }}" class="text-green-600 hover:underline text-sm ml-2">Download</a>
                            <a href="{{ route('dosen.materials.edit', $materi->id) }}" class="text-blue-600 hover:underline text-sm ml-2">Edit</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-gray-500">Belum ada materi. <a href='{{ route('dosen.materials.create') }}' class='text-blue-600 hover:underline'>Upload materi</a></div>
            @endif
        </div>
        {{-- List tugas milik dosen --}}
        <div class="bg-white rounded-xl shadow p-6 mt-8">
            <h3 class="text-xl font-bold mb-4">Tugas yang Anda Buat</h3>
            @if($tugasSaya->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($tugasSaya as $tugas)
                        <div class="flex items-center bg-yellow-50 rounded-lg p-4 shadow hover:shadow-md transition">
                            <span class="mr-4">
                                <!-- ClipboardDocument Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-yellow-600">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6.75V5.25A2.25 2.25 0 0014.25 3h-4.5A2.25 2.25 0 007.5 5.25v1.5M12 12v3.75m0 0h3.75m-3.75 0H8.25m3.75 0V21m6-14.25v12A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-12A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0120.25 6.75z" />
                                </svg>
                            </span>
                            <div class="flex-1">
                                <div class="font-semibold text-lg">{{ $tugas->judul }}</div>
                                <div class="text-sm text-gray-600">Deadline: {{ $tugas->deadline ? \Carbon\Carbon::parse($tugas->deadline)->format('d M Y H:i') : '-' }}</div>
                            </div>
                            @if($tugas->file_path)
                            <a href="{{ route('dosen.tugas.download', $tugas->id) }}" class="text-green-600 hover:underline text-sm ml-2">Download</a>
                            @endif
                            <a href="{{ route('dosen.tugas.edit', $tugas->id) }}" class="text-blue-600 hover:underline text-sm ml-2">Edit</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-gray-500">Belum ada tugas. <a href='{{ route('dosen.tugas.create') }}' class='text-blue-600 hover:underline'>Buat tugas</a></div>
            @endif
        </div>
    </div>
</div>
@endsection 