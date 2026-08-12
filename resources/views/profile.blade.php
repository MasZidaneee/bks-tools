@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Akun & Aktivitas</h2>
        </div>
        <div class="flex items-center space-x-2 text-sm text-gray-500">
            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 font-semibold rounded-full">Biro Kerja Sama</span>
            <span class="px-3 py-1 bg-gray-100 rounded-full font-mono">UID: #{{ Auth::id() }}</span>
        </div>
    </div>

    {{-- SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- SISI KIRI: METADATA KEAMANAN & SESI --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Header Kartu dengan Gradasi Halus --}}
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 h-24 relative">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
                </div>
                
                <div class="px-6 pb-6">
                    {{-- Avatar Inisial --}}
                    <div class="relative -mt-12 mb-5 text-center">
                        <div class="w-24 h-24 bg-white p-1.5 rounded-2xl shadow-md inline-block">
                            <div class="w-full h-full bg-gradient-to-tr from-indigo-600 to-indigo-400 text-white rounded-xl flex items-center justify-center font-bold text-3xl shadow-inner">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </div>
                    </div>
                    
                    {{-- Detail Informasi Pengguna --}}
                    <div class="space-y-4 border-b pb-5 border-gray-100">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nama Pengguna</label>
                            <div class="text-sm font-bold text-gray-800 bg-gray-50/80 px-3 py-2 rounded-xl border border-gray-100">
                                {{ Auth::user()->name }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Email Institusi</label>
                            <div class="text-sm font-medium text-gray-600 bg-gray-50/80 px-3 py-2 rounded-xl border border-gray-100 truncate" title="{{ Auth::user()->email }}">
                                {{ Auth::user()->email }}
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Hak Akses Sistem</label>
                            <div class="mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.9L10 1.154l7.834 3.746A1 1 0 0118.5 5.79v5a7 7 0 01-4.043 6.315L10 18.846l-4.457-1.741A7 7 0 015.5 10.79v-5a1 1 0 01.666-.89zM10 5a2 2 0 100 4 2 2 0 000-4zm0 6a4 4 0 00-4 4v.182h8V15a4 4 0 00-4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Staff Biro Kerja Sama
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Metadata Sesi Keamanan --}}
                    <div class="py-4 space-y-3 text-xs border-b border-gray-100">
                        <div class="flex justify-between items-center bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <span class="text-gray-500 font-medium">Status Sesi</span>
                            <span class="flex items-center text-emerald-600 font-bold bg-white px-2.5 py-1 rounded-lg border border-gray-100 shadow-sm">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span>
                                Aktif (chrome)
                            </span>
                        </div>
                        <div class="flex justify-between items-center px-1">
                            <span class="text-gray-500 font-medium">Terakhir Login</span>
                            <span class="text-gray-700 font-bold font-mono bg-gray-100 px-2 py-0.5 rounded-md text-[11px]">
                                {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->format('d M 2026') }}
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Ganti Password --}}
                    <button type="button" onclick="triggerPasswordModal()" class="w-full mt-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl shadow-md shadow-indigo-100 transition duration-150 active:scale-[0.98] text-xs flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                        Ganti Password Akun
                    </button>
                </div>
            </div>
            
            {{-- Statistik Ringkas Akun --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-indigo-50/60 p-4 rounded-2xl border border-indigo-100/50 flex flex-col justify-between shadow-sm">
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-wider">Total Dokumen</p>
                    <p class="text-3xl font-black text-indigo-700 mt-2">
                        {{ \DB::table('histories')->where('user_id', Auth::id())->count() }} 
                        <span class="text-xs font-medium text-indigo-400">File</span>
                    </p>
                </div>
                <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-100/50 flex flex-col justify-between shadow-sm">
                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider">File Terenkripsi</p>
                    <p class="text-3xl font-black text-emerald-700 mt-2">
                        {{ \DB::table('histories')->where('user_id', Auth::id())->where('is_encrypted', 1)->count() }} 
                        <span class="text-xs font-medium text-emerald-400">File</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: AUDIT TRAIL / LOG AKTIVITAS --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6 border-b pb-4">
                    <h3 class="font-bold text-gray-800 flex items-center text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Log Audit Aktivitas Dokumen Terbaru
                    </h3>
                    <a href="{{ route('history') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center">
                        Lihat Semua Histori
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                @php
                    // Ambil 5 riwayat terbaru untuk fungsi audit trail personal
                    $userUploads = \DB::table('histories')
                                    ->where('user_id', Auth::id())
                                    ->orderBy('created_at', 'desc')
                                    ->limit(5)
                                    ->get();
                @endphp

                @if($userUploads->count() > 0)
                    <div class="relative border-l-2 border-gray-100 ml-4 space-y-6 py-2">
                        @foreach($userUploads as $upload)
                            <div class="relative pl-6 group">
                                @if($upload->is_encrypted)
                                    <span class="absolute -left-[7px] top-1.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white ring-4 ring-emerald-50 transition group-hover:scale-110"></span>
                                @else
                                    <span class="absolute -left-[7px] top-1.5 w-3 h-3 bg-amber-500 rounded-full border-2 border-white ring-4 ring-amber-50 transition group-hover:scale-110"></span>
                                @endif
                                
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 p-3 bg-gray-50 rounded-xl group-hover:bg-gray-100/80 transition duration-150">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-gray-800 flex items-center flex-wrap gap-2">
                                            <span>Otomatisasi Berkas Berhasil</span>
                                            <span class="text-[10px] font-mono px-2 py-0.5 rounded-md tracking-wide {{ $upload->is_encrypted ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $upload->is_encrypted ? 'AES-256 SECURE' : 'UNENCRYPTED' }}
                                            </span>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Melakukan pemisahan & klasifikasi pada dokumen: 
                                            <span class="font-mono text-indigo-600 bg-white border border-gray-100 px-1.5 py-0.5 rounded block sm:inline-block mt-1 sm:mt-0 max-w-full truncate">
                                                {{ $upload->filename ?? 'Dokumen Tanpa Judul' }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right flex-shrink-0 mt-2 sm:mt-0 pl-0 sm:pl-4 border-t sm:border-t-0 border-gray-200/60 pt-2 sm:pt-0">
                                        <p class="text-[11px] font-medium text-gray-400">Waktu Audit</p>
                                        <p class="text-xs font-semibold text-gray-600 mt-0.5">
                                            {{ \Carbon\Carbon::parse($upload->created_at)->timezone('Asia/Jakarta')->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        <p class="text-gray-400 text-sm italic">Belum ada jejak audit pemrosesan berkas untuk akun Anda.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Scripts Notifikasi & Fungsi Ganti Password --}}
<script>
    // 1. Notifikasi Sukses Bawaan Laravel
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 2500,
            showConfirmButton: false,
            customClass: {
                popup: 'rounded-2xl shadow-xl'
            }
        });
    @endif

    // 2. Fungsi Aktivasi Tombol Ganti Password (Memunculkan Pop-up Form)
    function triggerPasswordModal() {
        Swal.fire({
            title: 'Ganti Password Keamanan',
            html: `
                <form id="swalPasswordForm" action="{{ route('profile.update') }}" method="POST" class="text-left space-y-3 mt-4">
                    @csrf
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password Baru</label>
                        <input type="password" name="password" id="swal_password" placeholder="Minimal 8 karakter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="swal_password_confirmation" placeholder="Ulangi password baru" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:border-indigo-500">
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: 'Perbarui Password',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4F46E5', // Warna Indigo sesuai tema BKS TOOLS
            cancelButtonColor: '#EF4444',  // Warna Merah untuk batal
            customClass: {
                popup: 'rounded-3xl p-6 shadow-2xl',
                title: 'text-lg font-bold text-gray-800 border-b pb-3',
                confirmButton: 'rounded-xl px-4 py-2 text-sm font-semibold',
                cancelButton: 'rounded-xl px-4 py-2 text-sm font-semibold'
            },
            preConfirm: () => {
                const password = Swal.getPopup().querySelector('#swal_password').value;
                const confirmPassword = Swal.getPopup().querySelector('#swal_password_confirmation').value;
                
                // Validasi kilat di sisi client sebelum dikirim ke server
                if (!password || !confirmPassword) {
                    Swal.showValidationMessage(`Form tidak boleh kosong!`);
                    return false;
                }
                if (password.length < 8) {
                    Swal.showValidationMessage(`Password minimal harus 8 karakter!`);
                    return false;
                }
                if (password !== confirmPassword) {
                    Swal.showValidationMessage(`Konfirmasi password tidak cocok!`);
                    return false;
                }
                
                return true;
            }
        }).then((result) => {
            // Jika user klik "Perbarui Password" dan lolos validasi, kirim form ke Controller
            if (result.isConfirmed) {
                document.getElementById('swalPasswordForm').submit();
            }
        });
    }
</script>
@endsection