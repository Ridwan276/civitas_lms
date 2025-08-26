<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akses Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md flex flex-col items-center">
        <img src="/logo.png" alt="Logo" class="w-24 h-24 mb-4">
        <h1 class="text-2xl font-bold text-center mb-2">Akademik dan Sistem Informasi</h1>
        <p class="text-gray-600 text-center mb-6">Silahkan pilih halaman login sesuai dengan status masing-masing.</p>
        <div class="w-full">
            <div class="text-center text-gray-500 font-semibold mb-4">Akses Login</div>
            <a href="{{ route('login.role', ['role' => 'admin']) }}" class="block bg-blue-600 text-white rounded-lg py-3 mb-4 text-center font-bold text-lg hover:bg-blue-700 transition">Admin</a>
            <a href="{{ route('login.role', ['role' => 'dosen']) }}" class="block bg-purple-600 text-white rounded-lg py-3 mb-4 text-center font-bold text-lg hover:bg-purple-700 transition">Dosen</a>
            <a href="{{ route('login.role', ['role' => 'mahasiswa']) }}" class="block bg-blue-400 text-white rounded-lg py-3 text-center font-bold text-lg hover:bg-blue-500 transition">Mahasiswa</a>
        </div>
    </div>
</body>
</html> 