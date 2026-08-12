<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - {{ config('app.name', 'Laravel') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Styling Background Identik dengan Login */
        .login-bg {
            background-color: #f0f3fa; 
            background-image: 
                radial-gradient(at 10% 90%, #6366f1 0%, transparent 60%),
                radial-gradient(at 90% 10%, #3b82f6 0%, transparent 60%); 
            background-size: 150% 150%; 
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="login-bg min-h-screen antialiased">
    <div class="flex items-center justify-center min-h-screen p-4">

        {{-- KOTAK REGISTER DENGAN STYLE IDENTIK LOGIN --}}
        <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-2xl" x-data="{ showPassword: false }">

            {{-- HEADER & LOGO --}}
            <div class="mb-8 text-center">
                <img src="{{ asset('assets/logo-mb.png') }}" alt="Logo Biro Kerjasama" class="w-24 h-24 mx-auto mb-3 object-contain">
                <h1 class="text-3xl font-extrabold text-indigo-800 tracking-tight">{{ __('DAFTAR AKUN') }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ __('BKS TOOLS - Sistem Pemroses Dokumen') }}</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Input Nama --}}
                <div class="space-y-1">
                    <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Nama Lengkap') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3"
                        placeholder="Masukkan nama anda">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                {{-- Input Email --}}
                <div class="mt-5 space-y-1">
                    <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3"
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Input Password --}}
                <div class="mt-5 space-y-1">
                    <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
                    <div class="relative">
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3 pe-10"
                            placeholder="Minimal 8 karakter">

                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 end-0 pe-3 flex items-center text-gray-500 hover:text-indigo-600 transition">
                            <template x-if="showPassword">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.988 5.5A7.896 7.896 0 0 1 12 4.5c3.393 0 6.64 1.353 9.012 3.988M2.23 9.77c-1.34 2.892-1.34 6.368 0 9.26C4.6 22.015 8.8 23 12 23c3.2 0 7.4-0.985 9.77-3.97C23.34 16.138 23.34 12.662 22.77 9.77M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" />
                                </svg>
                            </template>
                            <template x-if="!showPassword">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.988 5.5A7.896 7.896 0 0 1 12 4.5c3.393 0 6.64 1.353 9.012 3.988M2.23 9.77c-1.34 2.892-1.34 6.368 0 9.26C4.6 22.015 8.8 23 12 23c3.2 0 7.4-0.985 9.77-3.97C23.34 16.138 23.34 12.662 22.77 9.77M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12ZM12 4.5c3.393 0 6.64 1.353 9.012 3.988M2.23 9.77c-1.34 2.892-1.34 6.368 0 9.26C4.6 22.015 8.8 23 12 23c3.2 0 7.4-0.985 9.77-3.97C23.34 16.138 23.34 12.662 22.77 9.77M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" />
                                </svg>
                            </template>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                {{-- Input Konfirmasi Password --}}
                <div class="mt-5 space-y-1">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">{{ __('Konfirmasi Password') }}</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3"
                        placeholder="Ulangi password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                {{-- Tombol Register --}}
                <div class="mt-8">
                    <button type="submit" 
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3 px-4 rounded-lg transition shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Daftar Sekarang') }}
                    </button>
                </div>

                {{-- Link Kembali ke Login --}}
                <div class="mt-6 text-center text-sm text-gray-600">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Login di sini
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>