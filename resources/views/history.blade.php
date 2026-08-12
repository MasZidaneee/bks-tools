@extends('layouts.app')

@section('content')
<div class="card p-6 bg-white shadow rounded-xl">

    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Histori Pemrosesan Dokumen</h2>
        </div>
    </div>

    {{-- SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if($histories->count() > 0)
        <div class="overflow-x-auto mt-4">
            <table class="min-w-full text-sm border rounded-lg overflow-hidden">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="py-3 px-4 text-left">Tanggal</th>
                        <th class="py-3 px-4 text-left">Nama File Asli</th>
                        <th class="py-3 px-4 text-left">Hal. IA</th>
                        <th class="py-3 px-4 text-left">Hal. Laporan</th>
                        <th class="py-3 px-4 text-left">Status Keamanan</th>
                        <th class="py-3 px-4 text-left">Hasil Download</th>
                        
                        {{-- 🔒 PENGAMAN HEAD TABLE: Hanya tampilkan header "Aksi" jika user adalah Staf --}}
                        @if(auth()->user()->role === 'staf')
                            <th class="py-3 px-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($histories as $h)
                        <tr class="hover:bg-gray-50 transition">
                            {{-- TANGGAL --}}
                            <td class="py-3 px-4 text-gray-700 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($h->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                            </td>

                            {{-- NAMA FILE ASLI --}}
                            <td class="py-3 px-4 font-medium text-gray-800">
                                {{ $h->filename ?? 'Unknown File' }}
                            </td>

                            {{-- HAL. IA --}}
                            <td class="py-3 px-4">
                                @if(!empty($h->ia_pages) && $h->ia_pages !== '[]')
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs font-semibold">
                                        {{ is_array($h->ia_pages) ? count($h->ia_pages) : count(json_decode($h->ia_pages, true)) }} Hal
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>

                            {{-- HAL. LAPORAN --}}
                            <td class="py-3 px-4">
                                @if(!empty($h->laporan_pages) && $h->laporan_pages !== '[]')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">
                                        {{ is_array($h->laporan_pages) ? count($h->laporan_pages) : count(json_decode($h->laporan_pages, true)) }} Hal
                                    </span>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            
                            {{-- STATUS KEAMANAN --}}
                            <td class="py-3 px-4">
                                @if($h->is_encrypted)
                                    <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs font-bold flex items-center w-fit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                        </svg>
                                        Terenkripsi AES
                                    </span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded text-xs font-bold flex items-center w-fit">
                                        Tidak Terenkripsi
                                    </span>
                                @endif
                            </td>
                            
                            {{-- HASIL DOWNLOAD --}}
                            <td class="py-3 px-4">
                                @if(!empty($h->result_files))
                                    @php $files = is_array($h->result_files) ? $h->result_files : json_decode($h->result_files, true); @endphp
                                    <div class="flex flex-col space-y-1">
                                        @foreach($files as $name => $path)
                                            <a href="{{ route('download', ['file' => basename($path)]) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-4l-3 3m0 0l-3-3m3 3V4" />
                                                </svg>
                                                Download {{ strtoupper($name) }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">Tidak ada file</span>
                                @endif
                            </td>

                            {{-- 🔒 PENGAMAN BARIS AKSI: Tombol Hapus hanya dirender jika user bertindak sebagai Staf --}}
                            @if(auth()->user()->role === 'staf')
                                <td class="py-3 px-4 text-center">
                                    <form action="{{ route('history.delete', $h->id) }}" method="POST" id="delete-form-{{ $h->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $h->id }})" class="text-red-400 hover:text-red-600 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $histories->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-16 text-gray-500">
            <p class="text-lg font-medium">Belum ada histori ditemukan.</p>
        </div>
    @endif
</div>

{{-- SweetAlert2 Scripts --}}
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus record ini?',
            text: "Data histori dan file fisik akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>
@endsection