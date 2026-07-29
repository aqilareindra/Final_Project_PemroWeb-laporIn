<nav
    x-data="{ open: false }"
    class="sticky top-0 z-50 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 transition-colors duration-200"
>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex items-center">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">

                    <a
                        href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                        class="flex items-center gap-2"
                    >

                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-sm">

                            <span class="text-white font-bold text-lg">
                                L
                            </span>

                        </div>

                        <span class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                            LaporIn
                        </span>

                    </a>

                </div>


                <!-- Desktop Navigation -->
                <div class="hidden sm:flex items-center ml-10 gap-2">

                    @if (Auth::user()->role === 'admin')

                        <!-- Admin Dashboard -->
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ request()->routeIs('admin.dashboard')
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                        >
                            Dashboard
                        </a>

                        <!-- Admin Reports -->
                        <a
                            href="{{ route('admin.reports.index') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ request()->routeIs('admin.reports.*')
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                        >
                            Kelola Laporan
                        </a>

                    @else

                        <!-- User Dashboard -->
                        <a
                            href="{{ route('dashboard') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ request()->routeIs('dashboard')
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                        >
                            Dashboard
                        </a>

                        <!-- Buat Laporan -->
                        <a
                            href="{{ route('reports.create') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ request()->routeIs('reports.create')
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                        >
                            Buat Laporan
                        </a>

                        <!-- Laporan Saya -->
                        <a
                            href="{{ route('reports.index') }}"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition
                            {{ request()->routeIs('reports.index') || request()->routeIs('reports.show') || request()->routeIs('reports.edit')
                                ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'
                                : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                        >
                            Laporan Saya
                        </a>

                    @endif

                </div>

            </div>


            <!-- RIGHT SIDE -->
            <div class="hidden sm:flex items-center gap-3">

                <!-- Theme Toggle -->
                <button
                    @click="toggleTheme()"
                    type="button"
                    class="relative inline-flex items-center justify-center w-10 h-10 rounded-lg
                    text-slate-600 hover:bg-slate-100
                    dark:text-slate-300 dark:hover:bg-slate-800
                    transition"
                    title="Ganti tema"
                >

                    <!-- Sun -->
                    <svg
                        x-show="darkMode"
                        x-cloak
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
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

                    <!-- Moon -->
                    <svg
                        x-show="!darkMode"
                        x-cloak
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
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


                <!-- User Profile -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="flex items-center gap-3 px-3 py-2 rounded-lg
                            text-sm font-medium
                            text-slate-700 hover:bg-slate-100
                            dark:text-slate-200 dark:hover:bg-slate-800
                            transition"
                        >

                            <div class="w-9 h-9 rounded-full bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center">

                                <span class="text-sm font-semibold text-blue-700 dark:text-blue-400">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>

                            </div>

                            <div class="hidden md:block text-left">

                                <div class="font-semibold">
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ Auth::user()->role === 'admin' ? 'Administrator' : 'User' }}
                                </div>

                            </div>

                            <svg
                                class="w-4 h-4 text-slate-400"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>

                        </button>

                    </x-slot>


                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <div class="border-t border-slate-200 dark:border-slate-700"></div>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Logout
                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>


            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">

                <button
                    @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-lg
                    text-slate-500 hover:bg-slate-100
                    dark:text-slate-400 dark:hover:bg-slate-800
                    transition"
                >

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                    >

                        <path
                            :class="{ 'hidden': open, 'inline-flex': !open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{ 'hidden': !open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    <!-- Mobile Menu -->
    <div
        x-show="open"
        x-cloak
        x-transition
        class="sm:hidden border-t border-slate-200 dark:border-slate-800"
    >

        <div class="px-4 pt-3 pb-4 space-y-2">

            @if (Auth::user()->role === 'admin')

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Dashboard
                </a>

                <a
                    href="{{ route('admin.reports.index') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Kelola Laporan
                </a>

            @else

                <a
                    href="{{ route('dashboard') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Dashboard
                </a>

                <a
                    href="{{ route('reports.create') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Buat Laporan
                </a>

                <a
                    href="{{ route('reports.index') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Laporan Saya
                </a>

            @endif


            <!-- Theme Toggle Mobile -->
            <button
                @click="toggleTheme()"
                class="w-full flex items-center justify-between px-4 py-3 rounded-lg
                text-sm font-medium
                text-slate-700 hover:bg-slate-100
                dark:text-slate-200 dark:hover:bg-slate-800"
            >

                <span>
                    Tampilan
                </span>

                <span x-text="darkMode ? 'Dark Mode' : 'Light Mode'"></span>

            </button>


            <!-- Profile -->
            <div class="pt-4 mt-3 border-t border-slate-200 dark:border-slate-700">

                <div class="px-4 mb-3">

                    <div class="font-semibold text-slate-900 dark:text-white">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-sm text-slate-500 dark:text-slate-400">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <a
                    href="{{ route('profile.edit') }}"
                    class="block px-4 py-3 rounded-lg text-sm font-medium
                    text-slate-700 hover:bg-slate-100
                    dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left px-4 py-3 rounded-lg text-sm font-medium
                        text-red-600 hover:bg-red-50
                        dark:text-red-400 dark:hover:bg-red-900/20"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>