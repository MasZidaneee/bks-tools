<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ $pageTitle ?? 'BKS TOOLS' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 6px 20px rgba(0,0,0,0.05); }
        .muted { color: #6b7280; }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen flex">

        <aside class="flex flex-col w-64 h-screen px-5 py-8 overflow-y-auto bg-indigo-900 border-r rtl:border-r-0 rtl:border-l dark:bg-gray-900 dark:border-gray-700">
    
            {{-- BAGIAN LOGO (HEADER SIDEBAR) --}}
            <div class="px-2 mb-8">
                <div class="flex flex-col items-center bg-white/10 p-5 rounded-3xl backdrop-blur-md border border-white/10 shadow-xl">
                    {{-- Logo dengan Frame Putih Bersih --}}
                    <div class="w-20 h-20 bg-white rounded-2xl p-2 shadow-2xl flex items-center justify-center transform transition hover:rotate-3">
                        <img src="{{ asset('assets/logo-mb.png') }}" alt="Logo BKS" class="w-full h-full object-contain">
                    </div>
                    
                    {{-- Teks Brand --}}
                    <div class="text-center mt-4">
                        <h1 class="text-xl font-black text-white tracking-tighter">BKS TOOLS</h1>
                        <div class="h-1 w-12 bg-indigo-400 mx-auto rounded-full mt-1"></div>
                        <p class="text-[10px] text-indigo-200 uppercase font-bold tracking-[0.2em] mt-2 leading-tight">
                            Document System
                        </p>
                    </div>
                </div>
            </div>

            {{-- MENU NAVIGASI --}}
            <div class="flex flex-col justify-between flex-1 mt-2">
                <nav class="space-y-2">
                    {{-- 1. Dashboard (Bisa dilihat Staf & Kabag) --}}
                    <a class="flex items-center px-4 py-3 transition-all duration-300 rounded-xl group {{ request()->routeIs('dashboard') ? 'bg-white text-indigo-900 shadow-lg' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}" 
                    href="{{ route('dashboard') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-colors group-hover:text-indigo-400 {{ request()->routeIs('dashboard') ? 'text-indigo-900' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="mx-4 font-bold text-sm">Dashboard</span>
                    </a>

                    {{-- 2. KHUSUS ROLE STAF: Menu Upload & Proses Dokumen --}}
                    @if(auth()->user()->role === 'staf')
                        <a class="flex items-center px-4 py-3 transition-all duration-300 rounded-xl group {{ request()->routeIs('upload') ? 'bg-white text-indigo-900 shadow-lg' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}" 
                        href="{{ route('upload') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-colors group-hover:text-indigo-400 {{ request()->routeIs('upload') ? 'text-indigo-900' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span class="mx-4 font-bold text-sm">Upload Dokumen</span>
                        </a>
                    @endif

                    {{-- 3. KHUSUS ROLE KABAG: Menu Panel Audit Log --}}
                    @if(auth()->user()->role === 'kabag')
                        <a class="flex items-center px-4 py-3 transition-all duration-300 rounded-xl group {{ request()->routeIs('kabag.audit') ? 'bg-red-600 text-white shadow-lg' : 'text-red-200 hover:bg-red-500/20 hover:text-white' }}" 
                        href="{{ route('kabag.audit') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-colors group-hover:text-red-300 {{ request()->routeIs('kabag.audit') ? 'text-white' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="mx-4 font-bold text-sm">Log Audit Sistem</span>
                        </a>
                    @endif

                    {{-- 4. Histori Umum (Bisa dilihat Staf & Kabag) --}}
                    <a class="flex items-center px-4 py-3 transition-all duration-300 rounded-xl group {{ request()->routeIs('history') ? 'bg-white text-indigo-900 shadow-lg' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}" 
                    href="{{ route('history') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-colors group-hover:text-indigo-400 {{ request()->routeIs('history') ? 'text-indigo-900' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="mx-4 font-bold text-sm">Histori</span>
                    </a>

                    {{-- 5. Profil (Bisa dilihat Staf & Kabag) --}}
                    <a class="flex items-center px-4 py-3 transition-all duration-300 rounded-xl group {{ request()->routeIs('profile') ? 'bg-white text-indigo-900 shadow-lg' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}" 
                    href="{{ route('profile') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-colors group-hover:text-indigo-400 {{ request()->routeIs('profile') ? 'text-indigo-900' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="mx-4 font-bold text-sm">Akun & Aktivitas</span>
                    </a>
                </nav>

                {{-- BAGIAN USER INFO (FOOTER SIDEBAR) --}}
                <div class="mt-6 border-t border-white/10 pt-6">
                    <div class="flex items-center p-3 bg-black/20 rounded-2xl border border-white/5">
                        {{-- Inisial Avatar --}}
                        <div class="flex items-center justify-center w-10 h-10 bg-indigo-500 rounded-xl text-white font-black shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        
                        <div class="ml-3 overflow-hidden">
                            <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                            {{-- DINAMIS: Menampilkan label role berdasarkan isi database secara real-time --}}
                            <p class="text-[10px] text-indigo-300 font-black truncate uppercase tracking-wider">
                                {{ auth()->user()->role === 'kabag' ? 'KABAG USER' : 'STAFF USER' }}
                            </p>
                        </div>

                        {{-- Tombol Logout Ringkas --}}
                        <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                            @csrf
                            <button type="submit" class="p-1.5 text-indigo-300 hover:text-white hover:bg-red-500/20 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto h-screen">
            <div>
                @yield('content')
            </div>
        </main>

        {{-- START: FORMULIR LOGOUT TERSEMBUNYI --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
        {{-- END: FORMULIR LOGOUT TERSEMBUNYI --}}

    </div>

    <div x-data="{ show:false, msg:'' }"
        x-show="show"
        x-transition
        x-on:notify.window="msg = $event.detail; show = true; setTimeout(()=>show=false,3500)"
        class="fixed bottom-6 right-6 bg-green-600 text-white px-4 py-2 rounded shadow-lg">
        <span x-text="msg"></span>
    </div>

</body>
</html>