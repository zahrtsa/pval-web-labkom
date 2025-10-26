<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <!-- Primary Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left Section -->
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-indigo-600" />
                        </a>
                    @else
                        <a href="{{ route('mahasiswa.dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-indigo-600" />
                        </a>
                    @endif
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-6 sm:flex">
                    @if(Auth::user()->role === 'admin')
                        <!-- Admin Navigation -->
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            <i class="fas fa-home mr-1 text-xs"></i> Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('admin.mahasiswas.index')" :active="request()->routeIs('admin.mahasiswas.*')">
                            <i class="fas fa-user-graduate mr-1 text-xs"></i> Mahasiswa
                        </x-nav-link>
                        <x-nav-link :href="route('admin.labs.index')" :active="request()->routeIs('admin.labs.*')">
                            <i class="fas fa-flask mr-1 text-xs"></i> Lab
                        </x-nav-link>
                        <x-nav-link :href="route('admin.komputers.index')" :active="request()->routeIs('admin.komputers.*')">
                            <i class="fas fa-desktop mr-1 text-xs"></i> Komputer
                        </x-nav-link>
                        <x-nav-link :href="route('admin.jadwals.index')" :active="request()->routeIs('admin.jadwals.*')">
                            <i class="fas fa-calendar-alt mr-1 text-xs"></i> Jadwal Praktikum
                        </x-nav-link>

                    @else
                        <!-- Mahasiswa Navigation -->
                        <x-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                            <i class="fas fa-tachometer-alt mr-1 text-xs"></i> Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('mahasiswa.penggunaan.index')" :active="request()->routeIs('mahasiswa.penggunaan.*')">
                            <i class="fas fa-desktop mr-1 text-xs"></i> Penggunaan Komputer
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right Section -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Dropdown Settings -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:text-indigo-700 focus:outline-none transition duration-150 ease-in-out">
                            <i class="fas fa-user-circle text-indigo-500"></i>
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- User Info -->
                        <div class="px-4 py-3 border-b border-gray-100">
                            <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                            @if(Auth::user()->role === 'mahasiswa' && Auth::user()->mahasiswa?->nim)
                                <div class="font-medium text-xs text-gray-400">NIM: {{ Auth::user()->mahasiswa->nim }}</div>
                            @endif
                        </div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-sign-out-alt mr-1"></i> {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-indigo-600 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Nav (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.mahasiswas.index')" :active="request()->routeIs('admin.mahasiswas.*')">
                    Mahasiswa
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.labs.index')" :active="request()->routeIs('admin.labs.*')">
                    Lab
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.komputers.index')" :active="request()->routeIs('admin.komputers.*')">
                    Komputer
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.jadwals.index')" :active="request()->routeIs('admin.jadwals.*')">
                    Jadwal Praktikum
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('mahasiswa.dashboard')" :active="request()->routeIs('mahasiswa.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('mahasiswa.penggunaan.index')" :active="request()->routeIs('mahasiswa.penggunaan.*')">
                    Penggunaan Komputer
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive User Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-sign-out-alt mr-1"></i> {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
