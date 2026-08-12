@extends('layouts.app')

@section('content')
<div class="space-y-8">

    {{-- KARTU STATISTIK UTAMA --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="rounded-xl bg-gradient-to-r from-indigo-500 to-indigo-700 text-white p-6 shadow-xl">
            <div class="text-sm opacity-80">Total Dokumen (Keseluruhan)</div> 
            <div class="text-4xl font-extrabold mt-2">{{ $stats['total_docs'] ?? 0 }}</div>
        </div>

        <div class="rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-700 text-white p-6 shadow-xl">
            <div class="text-sm opacity-80">Form IA Menunggu</div> 
            <div class="text-4xl font-extrabold mt-2">{{ $stats['ia_count'] ?? 0 }}</div>
        </div>

        <div class="rounded-xl bg-gradient-to-r from-cyan-500 to-sky-700 text-white p-6 shadow-xl">
            <div class="text-sm opacity-80">Form Laporan Selesai</div> 
            <div class="text-4xl font-extrabold mt-2">{{ $stats['lap_count'] ?? 0 }}</div>
        </div>

        <div class="rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 text-white p-6 shadow-xl">
            <div class="text-sm opacity-80">Waktu Rata-rata Proses</div> 
            <div class="text-4xl font-extrabold mt-2">{{ $stats['avg_time'] ?? 0 }}s</div>
        </div>
    </div>


    {{-- TABEL PEMROSESAN TERBARU --}}
    <div class="grid grid-cols-1 gap-6"> 

        <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-xl text-gray-800">Pemrosesan Terbaru</h3>
                
                <div class="flex space-x-3 items-center">
                    {{-- FILTER DINAMIS: Tombol berubah otomatis menyesuaikan Role yang login --}}
                    @if(auth()->user()->role === 'staf')
                        {{-- Muncul Hanya untuk Staf --}}
                        <a href="{{ route('history') }}"
                            class="text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg font-semibold transition shadow-md text-sm">
                                📜 Lihat Riwayat Proses
                        </a>
                    @elseif(auth()->user()->role === 'kabag')
                        {{-- Muncul Hanya untuk Kabag sebagai shortcut pengawasan --}}
                        <a href="{{ route('kabag.audit') }}"
                            class="text-center bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-semibold transition shadow-md text-sm">
                                ⚙️ Lihat Log Aktivitas
                        </a>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                
                @php
                    // Menggunakan properti object -> (bukan array [])
                    $hasActionLink = collect($recent)->contains(fn($r) => isset($r->file_path) || isset($r->result_files));
                @endphp

                <table class="min-w-full text-sm divide-y">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-gray-600">Nama File</th>
                            <th class="px-4 py-3 text-left text-gray-600">Status Encrypt</th>
                            <th class="px-4 py-3 text-left text-gray-600">Tanggal</th>
                            @if($hasActionLink)
                                <th class="px-4 py-3 text-left text-gray-600">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y">
                        @forelse($recent as $r)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $r->filename ?? 'File Terdeteksi' }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $r->is_encrypted ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $r->is_encrypted ? 'Encrypted' : 'Normal' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ date('d M Y', strtotime($r->created_at)) }}</td>
                                
                                @if($hasActionLink)
                                    <td class="px-4 py-3">
                                        <a href="{{ route('history') }}" class="text-indigo-600 hover:text-indigo-900 text-xs font-bold">Detail</a>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                {{-- FIX: Menyesuaikan jumlah kolom dinamismu --}}
                                <td colspan="{{ $hasActionLink ? 4 : 3 }}" class="text-center py-6 text-gray-500">
                                    Belum ada proses terbaru yang tercatat.
                                </td>
                            </tr>
                        @endforelse {{-- FIX: Mengubah @endforeach menjadi @endforelse --}}
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>
@endsection