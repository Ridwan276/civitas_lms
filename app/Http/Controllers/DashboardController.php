<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan Auth diimpor

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Dapatkan nama user yang sudah login
        $userName = Auth::user()->name;

        $pengumuman_terbaru = [
            [
                'judul' => 'INFO BATAS PEMBAYARAN UAS SEMESTER GENAP 2024-2025',
                'isi' => 'Batas pembayaran UAS semester genap adalah tanggal 30 Juni 2025. Pembayaran dapat dilakukan melalui bank atau online payment.',
                'tanggal' => '26 Juni 2025',
            ],
            [
                'judul' => 'INFO PELAKSANAAN UAS SEMESTER GENAP 2024-2025',
                'isi' => 'Pelaksanaan UAS semester genap dimulai 1 Juli 2025. Jadwal lengkap dapat dilihat di menu Jadwal Kuliah.',
                'tanggal' => '26 Juni 2025',
            ],
            [
                'judul' => 'PENGUMUMAN LIBUR SEMESTER',
                'isi' => 'Libur semester akan dimulai tanggal 15 Juli 2025. Selamat berlibur dan jaga kesehatan!',
                'tanggal' => '25 Juni 2025',
            ],
            [
                'judul' => 'INFO PRAKTIKUM LABORATORIUM',
                'isi' => 'Praktikum laboratorium akan dilaksanakan sesuai jadwal yang telah ditentukan. Pastikan membawa alat praktikum.',
                'tanggal' => '24 Juni 2025',
            ],
            [
                'judul' => 'PENGUMUMAN KELAS ONLINE',
                'isi' => 'Beberapa kelas akan dilaksanakan secara online melalui platform Zoom. Link meeting akan dikirim melalui email.',
                'tanggal' => '23 Juni 2025',
            ],
        ];

        // Data simulasi nilai terbaru
        $nilai_terbaru = [
            [
                'mata_kuliah' => 'Pemrograman Web',
                'nilai' => 'A',
                'sks' => 3,
                'semester' => 'Genap 2024/2025'
            ],
            [
                'mata_kuliah' => 'Basis Data',
                'nilai' => 'A-',
                'sks' => 3,
                'semester' => 'Genap 2024/2025'
            ],
            [
                'mata_kuliah' => 'Jaringan Komputer',
                'nilai' => 'B+',
                'sks' => 3,
                'semester' => 'Genap 2024/2025'
            ],
            [
                'mata_kuliah' => 'Algoritma & Pemrograman',
                'nilai' => 'A',
                'sks' => 4,
                'semester' => 'Genap 2024/2025'
            ],
            [
                'mata_kuliah' => 'Matematika Diskrit',
                'nilai' => 'B',
                'sks' => 3,
                'semester' => 'Genap 2024/2025'
            ],
        ];

        // Data dummy lain jika perlu
        $jadwal_hari_ini = [];

        return view('dashboard', [
            'highlight' => [
                'Huawei',
                'Yuquan',
                'Universitas Yatsi Madani',
                strtoupper($userName),
                'Mahasiswa'
            ],
            'period' => '2024/2025 Genap',
            'menu' => [
                'Beranda',
                'Kelas',
                'Kehadiran',
                'Nilai',
                'Pengaturan',
                'Bantuan'
            ],
            'tugas' => [
                'Kuizi Jijian',
                'Forum',
                'Video'
            ],
            'recent_searches' => [
                [
                    'query' => 'verceda',
                    'time' => '2 mins ago',
                    'results' => [
                        'verceda - Penelusuran Google google.com/search?g=verceda&sourceId=chna...',
                        'Verceh Build and deploy the best web experience icon'
                    ]
                ],
                [
                    'query' => 'proposal penelitian',
                    'time' => '1 day ago',
                    'results' => [
                        'proposal penelitian - Penelusuran Google google.com/search?p=proposal+penelitian&sourceId=chna...',
                        'PROPOSAL-PENELITIAN-Robertus-Kolm.pdf undana.ac.id/wip-content/uploads/2023/06/PRO...'
                    ]
                ]
            ],
            'pengumuman_terbaru' => $pengumuman_terbaru,
            'jadwal_hari_ini' => $jadwal_hari_ini,
            'nilai_terbaru' => $nilai_terbaru,
        ]);
    }

    public function pengumuman()
    {
        $pengumuman = [
            [
                'judul' => 'INFO BATAS PEMBAYARAN UAS SEMESTER GENAP 2024-2025',
                'tanggal' => '26 Juni 2025',
                'waktu' => '10:00 WIB',
                'isi' => 'Batas pembayaran UAS semester genap adalah tanggal 30 Juni 2025.',
                'baru' => true,
            ],
            [
                'judul' => 'INFO PELAKSANAAN UAS SEMESTER GENAP 2024-2025',
                'tanggal' => '26 Juni 2025',
                'waktu' => '09:00 WIB',
                'isi' => 'Pelaksanaan UAS semester genap dimulai 1 Juli 2025.',
                'baru' => false,
            ],
        ];
        return view('pengumuman', compact('pengumuman'));
    }

    public function bantuan()
    {
        $bantuan = [
            [
                'judul' => 'Video Tutorial',
                'deskripsi' => 'Panduan video penggunaan LMS secara visual dan praktis.',
                'icon' => 'video',
                'link' => 'https://www.youtube.com/watch?v=3Nt2ra-sZHg&list=PLdgvBqqJqMZ-bAzNjP9KYE3u-1R_m_u0v',
            ],
            [
                'judul' => 'Panduan',
                'deskripsi' => 'Dokumentasi lengkap fitur dan penggunaan LMS.',
                'icon' => 'doc',
                'link' => '/panduan',
            ],
            [
                'judul' => 'FAQ',
                'deskripsi' => 'Pertanyaan yang sering diajukan seputar LMS.',
                'icon' => 'faq',
                'link' => '/faq',
            ],
        ];
        return view('bantuan', compact('bantuan'));
    }

    public function admin()
    {
        $user = auth()->user();
        $totalUser = \App\Models\User::count();
        $totalDosen = \App\Models\User::where('role', 'dosen')->count();
        $totalMahasiswa = \App\Models\User::where('role', 'mahasiswa')->count();
        $totalKelas = \App\Models\Kelas::count();
        $totalMateri = \App\Models\Material::count();
        $totalTugas = \App\Models\Tugas::count();
        return view('admin.dashboard', compact('user', 'totalUser', 'totalDosen', 'totalMahasiswa', 'totalKelas', 'totalMateri', 'totalTugas'));
    }

    public function dosen()
    {
        $user = auth()->user();
        $kelasSaya = $user->kelasDibimbing()->get();
        $materiSaya = $user->materials()->latest()->get();
        $tugasSaya = $user->tugas()->latest()->get();
        $nilaiDiberikan = 0;
        return view('dosen.dashboard', compact('kelasSaya', 'materiSaya', 'tugasSaya', 'nilaiDiberikan', 'user'));
    }

    public function mahasiswa()
    {
        $user = auth()->user();
        $materiSaya = \App\Models\Material::latest()->get();
        return view('mahasiswa.dashboard', compact('user', 'materiSaya'));
    }

    public function jadwal()
    {
        $jadwals = [
            (object)[
                'mata_kuliah' => 'Sistem Kontrol',
                'kelas' => 'Reguler BM2305A',
                'hari' => 'Senin',
                'jam' => '18:20 - 20:00',
                'ruang' => 'TR.101',
                'pengajar' => 'FADHLI LUTHFIANSYAH S.Tr., M.T.I.',
                'ketidakhadiran' => 1,
            ],
            // ... data jadwal lain ...
        ];
        $materiDosen = \App\Models\Material::latest()->get();
        return view('jadwal', compact('jadwals', 'materiDosen'));
    }
}