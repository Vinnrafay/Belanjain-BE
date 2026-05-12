<x-pembeli-layout>
    <div class="min-h-screen bg-[#f3f4f5] py-5 dark:bg-black">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- PROMO TABS --}}
            <div class="flex items-center gap-8 overflow-x-auto border-b border-gray-200 bg-transparent pb-0 dark:border-gray-800">
                <button class="shrink-0 border-b-2 border-green-600 pb-3 text-sm font-bold text-green-600 dark:text-green-400">
                    For {{ auth()->user()->name }}
                </button>
                <button class="shrink-0 pb-3 text-sm font-semibold text-gray-700 hover:text-green-600 dark:text-gray-300">
                    Promo Hari Ini
                </button>
                <button class="shrink-0 pb-3 text-sm font-semibold text-gray-700 hover:text-green-600 dark:text-gray-300">
                    Produk Pilihan
                </button>
                <button class="shrink-0 pb-3 text-sm font-semibold text-gray-700 hover:text-green-600 dark:text-gray-300">
                    Belanja Cepat
                </button>
            </div>

            {{-- MAIN BANNER --}}
            <div class="relative overflow-hidden rounded-2xl bg-[#03ac0e] shadow-sm">
                <div class="grid min-h-[250px] grid-cols-1 lg:grid-cols-[1.5fr_1fr]">
                    <div class="flex flex-col justify-center p-6 text-white sm:p-8">
                        <div class="inline-flex w-fit items-center gap-2 rounded-md bg-black/20 px-3 py-1 text-xs font-bold">
                            <i class="fa-solid fa-bolt"></i>
                            Promo Belanjain
                        </div>

                        <h1 class="mt-5 max-w-xl text-3xl font-extrabold leading-tight sm:text-5xl">
                            Belanja Hemat Mulai Hari Ini
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-green-50">
                            Temukan produk favorit, metode pembayaran fleksibel, dan pilihan barang dari toko Belanjain.
                        </p>

                        <div class="mt-6 flex max-w-xl items-center gap-3 rounded-xl bg-white px-4 py-3 text-sm text-gray-500 shadow-sm">
                            <i class="fa-solid fa-magnifying-glass text-green-600"></i>
                            <span class="truncate">Cari produk favoritmu di Belanjain</span>
                        </div>
                    </div>

                    <div class="hidden items-center justify-center p-8 lg:flex">
                        <div class="grid w-full max-w-sm grid-cols-2 gap-4">
                            <div class="rounded-2xl bg-white p-5 text-gray-900 shadow-sm">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                                    <i class="fa-solid fa-truck-fast text-xl"></i>
                                </div>
                                <p class="mt-4 font-bold">Pesanan Mudah</p>
                                <p class="mt-1 text-xs leading-5 text-gray-500">Pantau belanjaan dari akunmu.</p>
                            </div>

                            <div class="rounded-2xl bg-white p-5 text-gray-900 shadow-sm">
                                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                                    <i class="fa-solid fa-shield-halved text-xl"></i>
                                </div>
                                <p class="mt-4 font-bold">Aman</p>
                                <p class="mt-1 text-xs leading-5 text-gray-500">Belanja lebih nyaman setiap hari.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOKOPEDIA-LIKE PANEL --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                    {{-- KATEGORI POPULER --}}
                    <div>
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Kategori Populer</h2>
                            <span class="text-sm font-bold text-green-600 dark:text-green-400">Lihat Semua</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button class="rounded-xl border border-gray-200 p-4 text-left transition hover:border-green-300 hover:bg-green-50 dark:border-gray-800 dark:hover:bg-green-950/30">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600 dark:bg-green-950">
                                        <i class="fa-solid fa-border-all"></i>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white">Semua</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Lihat produk</p>
                                    </div>
                                </div>
                            </button>

                            <button class="rounded-xl border border-gray-200 p-4 text-left transition hover:border-orange-300 hover:bg-orange-50 dark:border-gray-800 dark:hover:bg-orange-950/30">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-500 dark:bg-orange-950">
                                        <i class="fa-solid fa-hand-holding-dollar"></i>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white">COD</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Bayar di tempat</p>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>

                    {{-- TOP UP STYLE BOX --}}
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Metode Belanja</h2>
                            <span class="text-sm font-bold text-green-600 dark:text-green-400">Lihat Semua</span>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-800">
                            <div class="grid grid-cols-3 bg-gray-50 text-center text-sm font-bold text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                                <button class="border-b-2 border-green-600 px-4 py-3 text-green-600 dark:text-green-400">Semua</button>
                                <button class="px-4 py-3 hover:text-green-600">COD</button>
                                <button class="px-4 py-3 hover:text-green-600">Transfer</button>
                            </div>

                            <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-[1fr_auto] sm:items-end">
                                <div>
                                    <label class="mb-1.5 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        Cari Produk
                                    </label>
                                    <div class="flex items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-500 dark:border-gray-700 dark:bg-black dark:text-gray-400">
                                        <i class="fa-solid fa-magnifying-glass text-green-600"></i>
                                        <span class="truncate">Nama produk atau kategori</span>
                                    </div>
                                </div>

                                <button type="button" class="rounded-xl bg-green-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-green-700">
                                    Cari
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CATEGORY CHIPS --}}
                <div class="mt-6 flex gap-3 overflow-x-auto pb-1">
                    <button class="shrink-0 rounded-full border border-green-500 bg-green-50 px-4 py-2 text-sm font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                        <i class="fa-solid fa-border-all mr-1"></i> Semua Produk
                    </button>
                    <button class="shrink-0 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300">
                        <i class="fa-solid fa-hand-holding-dollar mr-1 text-orange-500"></i> COD
                    </button>
                    <button class="shrink-0 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300">
                        <i class="fa-solid fa-credit-card mr-1 text-blue-500"></i> Transfer
                    </button>
                    <button class="shrink-0 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:bg-gray-950 dark:text-gray-300">
                        <i class="fa-solid fa-wallet mr-1 text-purple-500"></i> Keduanya
                    </button>
                </div>
            </div>

            {{-- PRODUK GRID --}}
            <div>
                <div class="mb-4 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-900 dark:text-white">Produk Pilihanmu</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Rekomendasi produk yang tersedia di Belanjain.</p>
                    </div>
                    <span class="shrink-0 text-sm font-bold text-green-600 dark:text-green-400">
                        {{ $products->total() }} produk
                    </span>
                </div>

                @if($products->isEmpty())
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-20 text-center dark:border-gray-800 dark:bg-gray-950">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                            <i class="fa-solid fa-box-open text-2xl"></i>
                        </div>
                        <h3 class="mt-4 font-bold text-gray-900 dark:text-white">Belum ada produk</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Produk akan tampil di sini setelah tersedia.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
                        @foreach($products as $product)
                            <a href="{{ route('pembeli.products.show', $product) }}"
                               class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:border-green-300 hover:shadow-md dark:border-gray-800 dark:bg-gray-950 dark:hover:border-green-900">
                                <div class="relative aspect-square bg-gray-100 dark:bg-gray-900">
                                    @if($product->gambar)
                                        <img src="{{ Storage::url($product->gambar) }}"
                                             alt="{{ $product->nama_barang }}"
                                             class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-gray-300 dark:text-gray-700">
                                            <i class="fa-regular fa-image text-4xl"></i>
                                        </div>
                                    @endif

                                    <span class="absolute left-2 top-2 rounded bg-green-600 px-2 py-1 text-[11px] font-bold text-white">
                                        Promo
                                    </span>

                                    @if($product->stok === 0)
                                        <div class="absolute inset-0 flex items-center justify-center bg-black/50">
                                            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-gray-800">
                                                Stok Habis
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="space-y-2 p-3">
                                    <p class="line-clamp-2 min-h-[40px] text-sm font-semibold leading-5 text-gray-900 dark:text-white">
                                        {{ $product->nama_barang }}
                                    </p>

                                    <p class="text-base font-extrabold text-gray-900 dark:text-white">
                                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                                    </p>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="rounded bg-orange-50 px-1.5 py-0.5 text-[11px] font-bold text-orange-600 dark:bg-orange-950 dark:text-orange-300">Hemat</span>
                                        <span class="rounded bg-green-50 px-1.5 py-0.5 text-[11px] font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                            {{ $product->jenis_pembayaran }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                        <i class="fa-solid fa-star text-yellow-400"></i>
                                        <span>4.9</span>
                                        <span>•</span>
                                        <span>{{ $product->stok }} stok</span>
                                    </div>

                                    <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                        <i class="fa-solid fa-location-dot text-gray-400"></i>
                                        <span>Belanjain Store</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-8 rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</x-pembeli-layout>
