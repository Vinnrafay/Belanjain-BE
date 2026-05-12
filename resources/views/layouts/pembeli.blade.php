<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-black">
    {{-- MINI TOP BAR --}}
    <div class="hidden border-b border-gray-100 bg-white dark:border-gray-800 dark:bg-black lg:block">
        <div class="mx-auto flex h-8 max-w-7xl items-center justify-between px-4 text-xs sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-gray-500 dark:text-gray-400">
                <i class="fa-solid fa-mobile-screen-button text-green-600 dark:text-green-400"></i>
                <span>Gratis ongkir + banyak promo belanja di Belanjain</span>
                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
            </div>

            <div class="flex items-center gap-6 text-gray-500 dark:text-gray-400">
                <a href="{{ route('pembeli.index') }}" class="transition hover:text-green-600 dark:hover:text-green-400">
                    Beranda
                </a>
                <a href="{{ route('pembeli.riwayat') }}" class="transition hover:text-green-600 dark:hover:text-green-400">
                    Pesanan Saya
                </a>
                <a href="{{ route('pembeli.profil') }}" class="transition hover:text-green-600 dark:hover:text-green-400">
                    Akun
                </a>
            </div>
        </div>
    </div>

    {{-- MAIN NAV --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center gap-4">

            {{-- BRAND --}}
            <a href="{{ route('pembeli.index') }}" class="flex shrink-0 items-center gap-2">
                <span class="text-2xl font-extrabold tracking-tight text-green-600 dark:text-green-400">
                    Belanjain
                </span>
            </a>

            {{-- CATEGORY --}}
            <a href="{{ route('pembeli.index') }}"
               class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400 md:inline-flex">
                Kategori
            </a>

            {{-- SEARCH --}}
            <div class="hidden min-w-0 flex-1 md:block">
                <div class="flex items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-500 shadow-sm transition focus-within:border-green-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                    <span class="truncate">Cari di Belanjain</span>
                </div>
            </div>

            {{-- DESKTOP ICONS --}}
            <div class="ml-auto hidden items-center gap-1 sm:flex">
                <a href="{{ route('pembeli.riwayat') }}"
                   class="relative flex h-10 w-10 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-400 dark:hover:bg-gray-900 dark:hover:text-green-400"
                   title="Pesanan Saya">
                    <i class="fa-solid fa-cart-shopping text-lg"></i>
                    <span class="absolute right-1 top-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                        0
                    </span>
                </a>

                <a href="{{ route('pembeli.riwayat') }}"
                   class="relative flex h-10 w-10 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-400 dark:hover:bg-gray-900 dark:hover:text-green-400"
                   title="Riwayat">
                    <i class="fa-solid fa-bell text-lg"></i>
                </a>

                <div class="mx-2 h-6 w-px bg-gray-200 dark:bg-gray-700"></div>

                <a href="{{ route('pembeli.index') }}"
                   class="hidden items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400 lg:inline-flex">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-gray-600 dark:bg-gray-900 dark:text-gray-300">
                        <i class="fa-solid fa-store text-xs"></i>
                    </span>
                    Toko
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-full px-2 py-1.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 hover:text-green-600 focus:outline-none dark:text-gray-200 dark:hover:bg-gray-900 dark:hover:text-green-400">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-xs font-bold uppercase text-green-700 dark:bg-green-950 dark:text-green-300">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="hidden max-w-28 truncate lg:block">
                                {{ Auth::user()->name }}
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('pembeli.profil')">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-regular fa-user w-4 text-center text-gray-500"></i>
                                {{ __('Profil Saya') }}
                            </span>
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('pembeli.riwayat')">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-box w-4 text-center text-gray-500"></i>
                                {{ __('Pesanan Saya') }}
                            </span>
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="inline-flex items-center gap-2 text-red-600 dark:text-red-400">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                                    {{ __('Log Out') }}
                                </span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- MOBILE BUTTON --}}
            <button @click="open = ! open"
                    class="ml-auto inline-flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-green-600 focus:outline-none sm:hidden dark:text-gray-400 dark:hover:bg-gray-900 dark:hover:text-green-400">
                <i x-show="!open" class="fa-solid fa-bars text-lg"></i>
                <i x-show="open" class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        {{-- MOBILE SEARCH --}}
        <div class="pb-3 md:hidden">
            <div class="flex items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-500 shadow-sm dark:border-gray-700 dark:bg-gray-950 dark:text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-gray-400"></i>
                <span class="truncate">Cari di Belanjain</span>
            </div>
        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-gray-200 bg-white sm:hidden dark:border-gray-800 dark:bg-black">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('pembeli.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
               {{ request()->routeIs('pembeli.index')
                    ? 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300'
                    : 'text-gray-600 hover:bg-gray-100 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400' }}">
                <i class="fa-solid fa-house w-4 text-center"></i>
                Beranda
            </a>

            <a href="{{ route('pembeli.riwayat') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                <i class="fa-solid fa-cart-shopping w-4 text-center"></i>
                Pesanan Saya
            </a>

            <a href="{{ route('pembeli.profil') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                <i class="fa-regular fa-user w-4 text-center"></i>
                Profil
            </a>
        </div>

        <div class="border-t border-gray-200 px-4 py-4 dark:border-gray-800">
            <div class="flex items-center gap-3 rounded-xl bg-gray-50 px-3 py-3 dark:bg-gray-950">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-sm font-bold uppercase text-green-700 dark:bg-green-950 dark:text-green-300">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-gray-900 dark:text-white">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="truncate text-xs text-gray-500 dark:text-gray-400">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('pembeli.profil') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                    <i class="fa-regular fa-user w-4 text-center"></i>
                    Profil Saya
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-950 dark:hover:text-red-300">
                        <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                        Log Out
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>
