<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name', 'Laravel') }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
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

        {{-- KOTAK LOGIN --}}
        <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-2xl" x-data="{ showPassword: false }">

            {{-- HEADER & LOGO --}}
            <div class="mb-8 text-center">
                <img src="{{ asset('assets/logo-mb.png') }}" alt="Logo Biro Kerjasama" class="w-32 h-32 mx-auto mb-3 object-contain">
                <h1 class="text-3xl font-extrabold text-indigo-800 tracking-tight">{{ __('BKS TOOLS') }}</h1>
                <p class="text-sm text-gray-500 mt-2">{{ __('Sistem Pemroses Dokumen') }}</p>
            </div>

            {{-- Status Sesi (Registrasi Berhasil) --}}
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-600 rounded-lg text-sm font-medium flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="space-y-1">
                    <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                {{-- Password --}}
                <div class="mt-5 space-y-1">
                    <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>

                    <div class="relative">
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition p-3 pe-10">

                        {{-- Tombol Show/Hide Password --}}
                        <button type="button" 
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 end-0 pe-3 flex items-center text-gray-500 hover:text-indigo-600 transition"
                                aria-label="Toggle Password Visibility">
                            <template x-if="showPassword">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.391 8.854 7.248 6 12 6s8.609 2.854 9.964 5.678a1.012 1.012 0 010 .644C20.609 15.146 16.752 18 12 18s-8.609-2.854-9.964-5.678z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </template>
                            <template x-if="!showPassword">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.981 3.981a3.5 3.5 0 014.95 4.95m5.19 1.19a3.5 3.5 0 01-4.95-4.95M21 21l-2.121-2.121M3 3l2.121 2.121M12 6.5A5.5 5.5 0 116.5 12 5.5 5.5 0 0112 6.5z" />
                                </svg>
                            </template>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-5">
                    <label for="remember" class="inline-flex items-center cursor-pointer">
                        <input id="remember" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 hover:text-indigo-800 transition font-medium" href="{{ route('password.request') }}">
                            {{ __('Lupa Password?') }}
                        </a>
                    @endif
                </div>

                {{-- Tombol Login --}}
                <div class="mt-6">
                    <button type="submit" 
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold py-3 px-4 rounded-lg transition shadow-md active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('LOGIN') }}
                    </button>
                </div>

                <div class="mt-6 text-center text-sm text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition underline-offset-4 hover:underline">
                        Daftar Sekarang
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Notifikasi SweetAlert untuk Registrasi Berhasil --}}
    @if (session('status'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('status') }}",
            confirmButtonColor: '#4f46e5',
            timer: 4000
        });
    </script>
    @endif
</body>
</html>