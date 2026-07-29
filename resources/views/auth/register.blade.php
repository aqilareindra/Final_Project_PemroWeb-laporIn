<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="themeManager()"
    x-init="initTheme()"
    :class="{ 'dark': darkMode }">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Register - Laporin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function themeManager() {
            return {
                darkMode: true,

                initTheme() {
                    const savedTheme = localStorage.getItem('theme');

                    if (savedTheme === 'dark') {
                        this.darkMode = true;
                    } else if (savedTheme === 'light') {
                        this.darkMode = false;
                    } else {
                        this.darkMode = true;
                    }
                },

                toggleTheme() {
                    this.darkMode = !this.darkMode;

                    localStorage.setItem(
                        'theme',
                        this.darkMode ? 'dark' : 'light'
                    );
                }
            }
        }
    </script>

</head>


<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-200">

    <div class="min-h-screen flex flex-col">


        {{-- NAVBAR --}}
        <nav class="border-b
            border-slate-200 dark:border-slate-800
            bg-white dark:bg-slate-900
            transition-colors duration-200">

            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="h-16 flex items-center justify-between">


                    {{-- LOGO --}}
                    <a href="{{ url('/') }}" class="flex items-center gap-2">

                        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center">

                            <span class="text-white font-bold text-lg">
                                L
                            </span>

                        </div>

                        <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                            Laporin
                        </span>

                    </a>


                    {{-- RIGHT NAV --}}
                    <div class="flex items-center gap-5">


                        {{-- THEME SWITCHER --}}
                        <button
                            @click="toggleTheme()"
                            type="button"
                            class="w-10 h-10 rounded-lg
                            text-slate-600 hover:bg-slate-100
                            dark:text-slate-300 dark:hover:bg-slate-800
                            transition"
                            title="Ganti tema"
                        >

                            {{-- SUN --}}
                            <svg
                                x-show="darkMode"
                                x-cloak
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 mx-auto"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364-.707.707M6.343 17.657l-.707.707m12.728 0-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"
                                />

                            </svg>


                            {{-- MOON --}}
                            <svg
                                x-show="!darkMode"
                                x-cloak
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-5 h-5 mx-auto"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"
                                />

                            </svg>

                        </button>


                        <span class="text-sm text-slate-500 dark:text-slate-400">
                            Sudah punya akun?
                        </span>


                        <a
                            href="{{ route('login') }}"
                            class="px-4 py-2
                            bg-blue-600 hover:bg-blue-700
                            text-white
                            text-sm font-semibold
                            rounded-lg
                            transition"
                        >
                            Login
                        </a>

                    </div>

                </div>

            </div>

        </nav>


        {{-- REGISTER CONTENT --}}
        <main class="flex-1 flex items-center justify-center px-6 py-12">

            <div class="w-full max-w-md">


                {{-- HEADER --}}
                <div class="text-center mb-8">

                    <h1
                        class="mt-6
                        text-3xl
                        font-bold
                        text-slate-900 dark:text-white"
                    >
                        Buat Akun Laporin
                    </h1>


                    <p class="mt-2 text-slate-600 dark:text-slate-400">
                        Daftarkan akun untuk mulai membuat laporan fasilitas kampus.
                    </p>

                </div>


                {{-- REGISTER CARD --}}
                <div
                    class="bg-white dark:bg-slate-900
                    border border-slate-200 dark:border-slate-800
                    rounded-xl
                    p-7
                    shadow-xl
                    transition-colors duration-200"
                >


                    {{-- VALIDATION ERROR --}}
                    @if ($errors->any())

                        <div
                            class="mb-5
                            rounded-lg
                            border border-red-200 dark:border-red-800
                            bg-red-50 dark:bg-red-900/20
                            px-4 py-3"
                        >

                            <p class="text-sm font-medium text-red-600 dark:text-red-400">

                                Terdapat kesalahan pada data yang Anda masukkan.

                            </p>

                        </div>

                    @endif


                    <form method="POST" action="{{ route('register') }}">

                        @csrf


                        {{-- NAME --}}
                        <div>

                            <label
                                for="name"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Nama
                            </label>


                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama Anda"
                                class="mt-2
                                w-full
                                rounded-lg
                                border border-slate-300 dark:border-slate-700
                                bg-white dark:bg-slate-950
                                px-4 py-3
                                text-slate-900 dark:text-slate-100
                                placeholder-slate-400 dark:placeholder-slate-500
                                outline-none
                                transition
                                focus:border-blue-500
                                focus:ring-2
                                focus:ring-blue-500/20"
                            >


                            @error('name')

                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- EMAIL --}}
                        <div class="mt-5">

                            <label
                                for="email"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Email
                            </label>


                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Masukkan email Anda"
                                class="mt-2
                                w-full
                                rounded-lg
                                border border-slate-300 dark:border-slate-700
                                bg-white dark:bg-slate-950
                                px-4 py-3
                                text-slate-900 dark:text-slate-100
                                placeholder-slate-400 dark:placeholder-slate-500
                                outline-none
                                transition
                                focus:border-blue-500
                                focus:ring-2
                                focus:ring-blue-500/20"
                            >


                            @error('email')

                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- PASSWORD --}}
                        <div class="mt-5">

                            <label
                                for="password"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Password
                            </label>


                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Masukkan password Anda"
                                class="mt-2
                                w-full
                                rounded-lg
                                border border-slate-300 dark:border-slate-700
                                bg-white dark:bg-slate-950
                                px-4 py-3
                                text-slate-900 dark:text-slate-100
                                placeholder-slate-400 dark:placeholder-slate-500
                                outline-none
                                transition
                                focus:border-blue-500
                                focus:ring-2
                                focus:ring-blue-500/20"
                            >


                            @error('password')

                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- CONFIRM PASSWORD --}}
                        <div class="mt-5">

                            <label
                                for="password_confirmation"
                                class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                            >
                                Konfirmasi Password
                            </label>


                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password Anda"
                                class="mt-2
                                w-full
                                rounded-lg
                                border border-slate-300 dark:border-slate-700
                                bg-white dark:bg-slate-950
                                px-4 py-3
                                text-slate-900 dark:text-slate-100
                                placeholder-slate-400 dark:placeholder-slate-500
                                outline-none
                                transition
                                focus:border-blue-500
                                focus:ring-2
                                focus:ring-blue-500/20"
                            >


                            @error('password_confirmation')

                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>


                        {{-- REGISTER BUTTON --}}
                        <button
                            type="submit"
                            class="mt-6
                            w-full
                            rounded-lg
                            bg-blue-600
                            px-4 py-3
                            text-sm
                            font-semibold
                            text-white
                            hover:bg-blue-700
                            focus:outline-none
                            focus:ring-2
                            focus:ring-blue-500
                            focus:ring-offset-2
                            focus:ring-offset-white
                            dark:focus:ring-offset-slate-900
                            transition"
                        >
                            Buat Akun
                        </button>

                    </form>


                    {{-- LOGIN LINK --}}
                    <div class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">

                        Sudah memiliki akun?

                        <a
                            href="{{ route('login') }}"
                            class="font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition"
                        >
                            Login
                        </a>

                    </div>


                </div>


                {{-- BACK TO HOME --}}
                <div class="mt-6 text-center">

                    <a
                        href="{{ url('/') }}"
                        class="text-sm text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-300 transition"
                    >
                        ← Kembali ke halaman utama
                    </a>

                </div>


            </div>

        </main>


        {{-- FOOTER --}}
        <footer class="border-t border-slate-200 dark:border-slate-800">

            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6 text-center">

                <p class="text-sm text-slate-500 dark:text-slate-400">

                    © {{ date('Y') }} Laporin.
                    Sistem Pelaporan Fasilitas Kampus.

                </p>

            </div>

        </footer>


    </div>

</body>

</html>