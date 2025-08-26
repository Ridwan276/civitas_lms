@php
function isPreviewable($file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    return in_array($ext, ['pdf', 'jpg', 'jpeg', 'png']);
}
function isImage($file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    return in_array($ext, ['jpg', 'jpeg', 'png']);
}
function isPdf($file) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    return $ext === 'pdf';
}
@endphp
@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <div class="mb-4">
        <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow transition">Dashboard</a>
    </div>
    <div class="bg-white rounded-xl shadow p-8">
        <h2 class="text-2xl font-bold mb-4">Daftar Tugas</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-left">Judul</th>
                        <th class="px-4 py-2 text-left">Deskripsi</th>
                        <th class="px-4 py-2 text-left">Deadline</th>
                        <th class="px-4 py-2 text-left">File</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tugas as $tuga)
                        <tr>
                            <td class="px-4 py-2">{{ $tuga->judul }}</td>
                            <td class="px-4 py-2">{{ $tuga->deskripsi }}</td>
                            <td class="px-4 py-2">{{ $tuga->deadline ? \Carbon\Carbon::parse($tuga->deadline)->format('d M Y H:i') : '-' }}</td>
                            <td class="px-4 py-2">
                                @if($tuga->file_path)
                                    <a href="{{ route('mahasiswa.tugas.download', $tuga->id) }}" class="bg-green-500 text-white px-3 py-1 rounded text-sm">Download</a>
                                @else
                                    -
                                @endif
                                <div class="mt-2">
                                    @php
                                        $jawaban = \App\Models\JawabanTugas::where('tugas_id', $tuga->id)->where('mahasiswa_id', auth()->id())->first();
                                    @endphp
                                    @if($jawaban)
                                        <span class="text-xs text-green-600">Sudah upload</span>
                                        <a href="{{ asset('storage/' . $jawaban->file_path) }}" class="text-blue-600 underline ml-2 text-xs" target="_blank" download>Download Jawaban</a>
                                    @else
                                        <form action="{{ route('mahasiswa.tugas.upload', $tuga->id) }}" method="POST" enctype="multipart/form-data" class="mt-1 flex flex-col gap-1">
                                            @csrf
                                            <input type="file" name="jawaban" class="text-xs" required>
                                            <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Upload Jawaban</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada tugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection 