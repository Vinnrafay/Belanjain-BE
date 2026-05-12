<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                Belanjain Seller Center
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Kelola toko, produk, pesanan, dan pendapatan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f3f4f5] py-6 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- TOP TABS --}}
            <div class="rounded-2xl border border-gray-200 bg-white px-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center gap-8 overflow-x-auto">
                    <a href="{{ route('admin.dashboard') }}"
                       class="border-b-2 border-green-600 py-4 text-sm font-bold text-green-600 dark:text-green-400">
                        For {{ auth()->user()->name }}
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="py-4 text-sm font-semibold text-gray-700 transition hover:text-green-600 dark:text-gray-300 dark:hover:text-green-400">
                        Produk Toko
                    </a>

                    <a href="{{ route('admin.orders') }}"
                       class="py-4 text-sm font-semibold text-gray-700 transition hover:text-green-600 dark:text-gray-300 dark:hover:text-green-400">
                        Pesanan Masuk
                    </a>

                    <span class="py-4 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Performa Toko
                    </span>
                </div>
            </div>

            {{-- HERO MARKETPLACE --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="grid grid-cols-1 lg:grid-cols-3">
                    <div class="bg-green-600 p-6 text-white lg:col-span-2">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white text-green-600">
                                <i class="fa-solid fa-shop text-xl"></i>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-green-50">Belanjain</p>
                                <h3 class="text-2xl font-bold">Seller Center</h3>
                            </div>
                        </div>

                        <p class="mt-5 max-w-xl text-sm leading-6 text-green-50">
                            Pantau produk, pesanan, dan pendapatan toko kamu dari satu halaman.
                        </p>

                        <div class="mt-5 flex max-w-xl items-center gap-3 rounded-xl bg-white px-4 py-3 text-sm text-gray-500 shadow-sm">
                            <i class="fa-solid fa-magnifying-glass text-green-600"></i>
                            <span>Cari produk, pesanan, atau transaksi</span>
                        </div>
                    </div>

                    <div class="flex flex-col justify-center gap-3 bg-white p-6 dark:bg-gray-900">
                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                            <i class="fa-solid fa-circle-check"></i>
                            Toko Aktif
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Login sebagai</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ auth()->user()->name }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300">
                            <i class="fa-solid fa-user-shield text-green-600"></i>
                            <span class="font-semibold uppercase">{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MARKETPLACE MENU --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Kategori Seller</h3>
                    <span class="text-sm font-bold text-green-600 dark:text-green-400">Lihat Semua</span>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                    <a href="{{ route('admin.products.index') }}" class="group text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-green-50 text-green-600 ring-1 ring-green-100 transition group-hover:bg-green-100 dark:bg-green-950 dark:text-green-300 dark:ring-green-900">
                            <i class="fa-solid fa-box-open text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Produk</p>
                    </a>

                    <a href="{{ route('admin.orders') }}" class="group text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-orange-600 ring-1 ring-orange-100 transition group-hover:bg-orange-100 dark:bg-orange-950 dark:text-orange-300 dark:ring-orange-900">
                            <i class="fa-solid fa-bag-shopping text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Pesanan</p>
                    </a>

                    <div class="text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 ring-1 ring-blue-100 dark:bg-blue-950 dark:text-blue-300 dark:ring-blue-900">
                            <i class="fa-solid fa-wallet text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Keuangan</p>
                    </div>

                    <div class="text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-pink-50 text-pink-600 ring-1 ring-pink-100 dark:bg-pink-950 dark:text-pink-300 dark:ring-pink-900">
                            <i class="fa-solid fa-tags text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Promo</p>
                    </div>

                    <div class="text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-50 text-purple-600 ring-1 ring-purple-100 dark:bg-purple-950 dark:text-purple-300 dark:ring-purple-900">
                            <i class="fa-solid fa-chart-line text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Statistik</p>
                    </div>

                    <div class="text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-50 text-gray-600 ring-1 ring-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700">
                            <i class="fa-solid fa-gear text-xl"></i>
                        </div>
                        <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Setting</p>
                    </div>
                </div>
            </div>

            {{-- STATS --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Produk</p>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalProduk }}</p>
                        <i class="fa-solid fa-boxes-stacked text-2xl text-green-600"></i>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Pesanan</p>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPesanan }}</p>
                        <i class="fa-solid fa-receipt text-2xl text-orange-600"></i>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Pendapatan</p>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-xl font-bold text-gray-900 dark:text-white">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </p>
                        <i class="fa-solid fa-wallet text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            {{-- BOTTOM --}}
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm lg:col-span-2 dark:border-gray-800 dark:bg-gray-900">
                    <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                        <h3 class="font-bold text-gray-900 dark:text-white">Lanjutkan Aktivitas</h3>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-green-50 dark:hover:bg-green-950/30">
                            <i class="fa-solid fa-box-open w-5 text-center text-green-600"></i>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 dark:text-white">Kelola produk toko</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tambah, edit, dan hapus katalog produk.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-gray-300"></i>
                        </a>

                        <a href="{{ route('admin.orders') }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-orange-50 dark:hover:bg-orange-950/30">
                            <i class="fa-solid fa-truck-fast w-5 text-center text-orange-600"></i>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 dark:text-white">Pantau pesanan</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Lihat dan update status pesanan pelanggan.</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-gray-300"></i>
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="font-bold text-gray-900 dark:text-white">Info Toko</h3>

                    <div class="mt-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600 dark:text-gray-300">Status</span>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                Aktif
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600 dark:text-gray-300">Tanggal</span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                {{ now()->format('d M Y') }}
                            </span>
                        </div>

                        <div class="rounded-xl bg-green-50 p-4 text-sm leading-6 text-green-800 dark:bg-green-950/40 dark:text-green-200">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            Toko aktif dan siap menerima pesanan.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
