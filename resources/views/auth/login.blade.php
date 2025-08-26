<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ isset($role) ? ucfirst($role) : '' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md flex flex-col items-center">
        <img src="/logo.png" alt="Logo" class="w-24 h-24 mb-4">
        <h1 class="text-2xl font-bold text-center mb-2">Akademik Dan Sistem Informasi</h1>
        <p class="text-gray-600 text-center mb-6">Silakan login untuk masuk ke sistem</p>
        @if(isset($role))
            <span class="mb-4 inline-block px-3 py-1 rounded-full text-white text-xs font-semibold"
                style="background: {{ $role == 'admin' ? '#2563eb' : ($role == 'dosen' ? '#7c3aed' : '#38bdf8') }};">
                Login sebagai {{ ucfirst($role) }}
            </span>
        @endif
        <form method="POST" action="{{ route('login') }}" class="w-full space-y-5 mt-2">
            @csrf
            @if(isset($role))
                <input type="hidden" name="role" value="{{ $role }}">
            @endif
            <input id="email" name="email" type="email" required autofocus
                class="block w-full px-6 py-4 bg-gray-100 border border-gray-200 rounded-xl shadow focus:ring-2 focus:ring-blue-400 text-lg placeholder-gray-400"
                placeholder="Email" value="{{ old('email') }}">
            <input id="password" name="password" type="password" required
                class="block w-full px-6 py-4 bg-gray-100 border border-gray-200 rounded-xl shadow focus:ring-2 focus:ring-blue-400 text-lg placeholder-gray-400"
                placeholder="Password">
            <button type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-400 text-white font-bold text-lg shadow hover:from-blue-700 hover:to-blue-500 transition mb-2">
                Masuk
            </button>
            <div class="flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-gray-700 text-sm">Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Lupa password?</a>
            </div>
        </form>
    </div>
</body>
</html>