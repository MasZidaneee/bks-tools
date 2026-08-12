@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    
    {{-- Header Khusus Kabag --}}
    <div class="mb-6 border-b pb-4 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Panel Pengawasan & Log Audit</h2>
            <p class="text-sm text-gray-500 mt-1">Memantau rekam jejak aktivitas krusial (Update & Delete) yang dilakukan oleh Staf BKS.</p>
        </div>
        <div>
            <span class="px-3 py-1 bg-red-50 text-red-700 border border-red-100 font-bold text-xs rounded-full uppercase tracking-wider block text-center">
                Mode Akses: Kabag
            </span>
        </div>
    </div>

    {{-- Tabel Log Perubahan & Penghapusan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700 text-sm">Jejak Aktivitas Krusial Sistem</h3>
            <span class="text-xs text-gray-400">Diperbarui secara real-time</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider bg-gray-50/30">
                        <th class="py-3 px-6">Waktu Kejadian</th>
                        <th class="py-3 px-6">Nama Staf (Aktor)</th>
                        <th class="py-3 px-6">Aksi Kontrol</th>
                        <th class="py-3 px-6">Detail Deskripsi Aktivitas</th>
                        <th class="py-3 px-6">Identitas Perangkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @if($logs->count() > 0)
                        @foreach($logs as $log)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-6 font-mono text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($log->created_at)->timezone('Asia/Jakarta')->format('d M 2026, H:i') }} WIB
                                </td>
                                <td class="py-4 px-6 font-semibold text-gray-800">
                                    {{ $log->staff_name }}
                                </td>
                                <td class="py-4 px-6">
                                    @if(str_contains($log->activity, 'DELETE'))
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-red-100 text-red-700">
                                            {{ $log->activity }}
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-700">
                                            {{ $log->activity }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-gray-600">
                                    {{ $log->description }}
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-400 font-medium truncate max-w-[200px]" title="{{ $log->user_agent }}">
                                    {{ $log->ip_address }} 
                                    <span class="block text-[10px] text-gray-300 truncate">{{ $log->user_agent }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400 italic text-sm">
                                Belum ada aktivitas manipulasi data (Update/Delete) terdeteksi pada sistem BKS TOOLS.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Link --}}
        @if($logs->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/30">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection