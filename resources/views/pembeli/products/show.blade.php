<x-pembeli-layout>
    <div class="min-h-screen bg-[#f3f4f5] px-4 py-5 dark:bg-black">
        <div class="mx-auto max-w-7xl">

            {{-- Breadcrumb --}}
            <nav class="mb-4 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('pembeli.index') }}" class="hover:text-green-600 dark:hover:text-green-400">
                    Beranda
                </a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="truncate text-gray-700 dark:text-gray-300">
                    {{ $product->nama_barang }}
                </span>
            </nav>

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[360px_1fr_320px]">

                {{-- LEFT IMAGE --}}
                <div class="lg:sticky lg:top-24 lg:self-start">
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <div class="relative aspect-square overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-900">
                            @if ($product->gambar)
                                <img src="{{ asset('storage/' . $product->gambar) }}"
                                     alt="{{ $product->nama_barang }}"
                                     class="h-full w-full object-contain">
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center text-gray-300 dark:text-gray-700">
                                    <i class="fa-regular fa-image text-5xl"></i>
                                    <span class="mt-3 text-sm">Tidak ada gambar</span>
                                </div>
                            @endif

                            @if($product->stok === 0)
                                <div class="absolute inset-0 flex items-center justify-center bg-black/50">
                                    <span class="rounded-full bg-white px-4 py-2 text-sm font-bold text-gray-800">
                                        Stok Habis
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 rounded-xl bg-green-50 p-4 text-sm text-green-800 dark:bg-green-950/40 dark:text-green-200">
                            <i class="fa-solid fa-shield-halved mr-1 text-green-600 dark:text-green-400"></i>
                            Belanja aman di Belanjain.
                        </div>
                    </div>
                </div>

                {{-- CENTER INFO --}}
                <div class="space-y-5">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            @if (strtolower($product->jenis_pembayaran) === 'cod')
                                <span class="inline-flex items-center gap-1 rounded-md bg-green-50 px-2.5 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                    <i class="fa-solid fa-motorcycle"></i>
                                    COD Tersedia
                                </span>
                            @elseif (strtolower($product->jenis_pembayaran) === 'transfer')
                                <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                    <i class="fa-solid fa-building-columns"></i>
                                    Transfer Bank
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-md bg-purple-50 px-2.5 py-1 text-xs font-bold text-purple-700 dark:bg-purple-950 dark:text-purple-300">
                                    <i class="fa-solid fa-credit-card"></i>
                                    COD & Transfer
                                </span>
                            @endif

                            <span class="inline-flex items-center gap-1 rounded-md bg-orange-50 px-2.5 py-1 text-xs font-bold text-orange-600 dark:bg-orange-950 dark:text-orange-300">
                                <i class="fa-solid fa-tags"></i>
                                Promo
                            </span>
                        </div>

                        <h1 class="text-xl font-bold leading-snug text-gray-900 dark:text-white sm:text-2xl">
                            {{ $product->nama_barang }}
                        </h1>

                        <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                            <span class="flex items-center gap-1">
                                <i class="fa-solid fa-star text-yellow-400"></i>
                                4.9
                            </span>
                            <span>•</span>
                            <span>Terjual 12</span>
                            <span>•</span>
                            <span>Stok {{ $product->stok }}</span>
                        </div>

                        <p class="mt-5 text-3xl font-extrabold text-gray-900 dark:text-white">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- STORE INFO --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-950 dark:text-green-300">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 dark:text-white">Belanjain Store</p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>
                                        Indonesia
                                    </p>
                                </div>
                            </div>
                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                Aktif
                            </span>
                        </div>
                    </div>

                    {{-- DESCRIPTION --}}
                    @if ($product->deskripsi)
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                            <h2 class="font-bold text-gray-900 dark:text-white">Deskripsi Produk</h2>
                            <div class="mt-4 border-t border-gray-100 pt-4 text-sm leading-7 text-gray-600 dark:border-gray-800 dark:text-gray-300">
                                <p class="whitespace-pre-line">{{ $product->deskripsi }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- RIGHT CHECKOUT --}}
                <div class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <h2 class="font-bold text-gray-900 dark:text-white">Atur jumlah</h2>

                        @if ($product->stok > 0)
                            {{-- GET ke halaman checkout konfirmasi --}}
                            <form action="{{ route('pembeli.checkout') }}" method="GET" class="mt-4">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center overflow-hidden rounded-xl border border-gray-300 dark:border-gray-700">
                                        <button type="button" id="btn-minus"
                                            class="flex h-10 w-10 items-center justify-center text-lg font-bold text-gray-500 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                                            −
                                        </button>

                                        <input type="number" name="qty" id="qty" value="1" min="1" max="{{ $product->stok }}"
                                            class="h-10 w-14 border-0 bg-white p-0 text-center text-sm font-bold text-gray-900 focus:ring-0 dark:bg-gray-950 dark:text-white">

                                        <button type="button" id="btn-plus"
                                            class="flex h-10 w-10 items-center justify-center text-lg font-bold text-gray-500 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                                            +
                                        </button>
                                    </div>

                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                        Stok: {{ $product->stok }}
                                    </span>
                                </div>

                                <div class="mt-5 border-t border-gray-100 pt-4 dark:border-gray-800">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Subtotal</span>
                                        <span id="subtotal" class="text-lg font-extrabold text-gray-900 dark:text-white">
                                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-green-700">
                                    <i class="fa-solid fa-bolt"></i>
                                    Beli Sekarang
                                </button>

                                <a href="{{ route('pembeli.index') }}"
                                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-green-600 px-5 py-3 text-sm font-bold text-green-600 transition hover:bg-green-50 dark:hover:bg-green-950/30">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    Lanjut Belanja
                                </a>
                            </form>
                        @else
                            <div class="mt-4 rounded-xl bg-red-50 p-4 text-sm font-semibold text-red-700 dark:bg-red-950/40 dark:text-red-300">
                                <i class="fa-solid fa-ban mr-1"></i>
                                Produk sedang habis.
                            </div>
                            <button disabled
                                class="mt-5 w-full cursor-not-allowed rounded-xl bg-gray-200 px-5 py-3 text-sm font-bold text-gray-400 dark:bg-gray-800">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if ($product->stok > 0)
        <script>
            const qtyInput = document.getElementById('qty');
            const subtotal = document.getElementById('subtotal');
            const harga    = {{ $product->harga }};
            const maxStok  = {{ $product->stok }};

            function formatRupiah(n) {
                return 'Rp' + n.toLocaleString('id-ID');
            }

            function updateSubtotal() {
                const qty = parseInt(qtyInput.value) || 1;
                subtotal.textContent = formatRupiah(harga * qty);
            }

            document.getElementById('btn-plus').addEventListener('click', () => {
                let val = parseInt(qtyInput.value) || 1;
                if (val < maxStok) { qtyInput.value = val + 1; updateSubtotal(); }
            });

            document.getElementById('btn-minus').addEventListener('click', () => {
                let val = parseInt(qtyInput.value) || 1;
                if (val > 1) { qtyInput.value = val - 1; updateSubtotal(); }
            });

            qtyInput.addEventListener('change', () => {
                let val = parseInt(qtyInput.value);
                if (isNaN(val) || val < 1) qtyInput.value = 1;
                if (val > maxStok) qtyInput.value = maxStok;
                updateSubtotal();
            });
        </script>
    @endif
</x-pembeli-layout>