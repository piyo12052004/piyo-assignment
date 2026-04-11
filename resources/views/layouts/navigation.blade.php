<nav class="bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <!-- LEFT: Logo + Title -->
            <div class="flex items-center gap-3">
                <div class="bg-green-700 text-white rounded-lg p-2 text-lg">
                    🌲
                </div>
                <div>
                    <div class="font-semibold text-gray-800 dark:text-gray-100">
                        CLT Layup
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                        MANAGER
                    </div>
                </div>
            </div>

            <!-- CENTER: MENU -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                @if (request()->routeIs('dashboard'))
                    <a href="{{ route('dashboard') }}"
                        class="text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1">
                        Dashboard
                    </a>

                    <a href="{{ route('suppliers.index') }}"
                        class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">
                        Suppliers
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">
                        Dashboard
                    </a>

                    <a href="{{ route('suppliers.index') }}"
                        class="text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1">
                        Suppliers
                    </a>
                @endif
                {{-- <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard')
                        ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1'
                        : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition' }}">
                    Dashboard
                </a>

                <a href="{{ route('suppliers.index') }}"
                    class="{{ request()->routeIs('suppliers.index')
                        ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1'
                        : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition' }}">
                    Suppliers
                </a> --}}

                {{-- <a href="{{ route('layups.index') }}"
                    class="{{ request()->routeIs('layups.index')
                        ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1'
                        : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition' }}">
                    Layups
                </a> --}}

                {{-- <a href="{{ route('layers.index') }}"
                    class="{{ request()->routeIs('layers.index')
                        ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1'
                        : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition' }}">
                    Layers
                </a> --}}

                {{-- <a href="{{ route('suppliers.index') }}"
                    class="{{ request()->routeIs('suppliers.index')
                        ? 'text-green-700 dark:text-green-400 border-b-2 border-green-700 dark:border-green-400 pb-1'
                        : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition' }}">
                    Settings
                </a> --}}
            </div>

            <!-- RIGHT: ACTIONS -->
            <div class="flex items-center gap-4">

                <!-- DARK MODE TOGGLE -->
                <button @click="darkMode = !darkMode"
                    class="p-2 rounded-md bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 transition">

                    <span x-show="!darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>

                    </span>
                    <span x-show="darkMode">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>

                    </span>
                </button>

                <!-- Notification -->
                <div class="text-gray-500 dark:text-gray-400 text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>

                </div>

                <!-- Divider -->
                <div class="h-6 w-px bg-gray-300 dark:bg-gray-600"></div>

                <!-- User Info -->
                <div class="flex items-center gap-3">
                    <div class="bg-gray-300 dark:bg-gray-600 rounded-full w-8 h-8 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>

                    </div>
                    <div x-data="{ open: false }" class="relative text-sm">

                        <!-- Trigger -->
                        <button @click="open = !open" class="text-left">
                            <div class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ Auth::user()->name }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                {{ Auth::user()->email }}
                            </div>
                        </button>

                        <!-- Dropdown -->
                        <div x-show="open" @click.outside="open = false"
                            class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg overflow-hidden">

                            <!-- Profile -->
                            {{-- <a href="#"
                                class="block px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                                Profile
                            </a> --}}

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 dark:hover:bg-red-900">
                                    Logout
                                </button>
                            </form>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</nav>
