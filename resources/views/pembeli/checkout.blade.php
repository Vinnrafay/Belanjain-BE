<x-pembeli-layout>
    <div class="min-h-screen bg-[#f3f4f5] px-4 py-5 dark:bg-black">
        <div class="mx-auto max-w-7xl">

            {{-- Breadcrumb --}}
            <nav class="mb-5 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('pembeli.index') }}" class="hover:text-green-600 dark:hover:text-green-400">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="{{ route('pembeli.products.show', $product->id) }}"
                   class="max-w-xs truncate hover:text-green-600 dark:hover:text-green-400">
                    {{ $product->nama_barang }}
                </a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-gray-800 dark:text-gray-200">Checkout</span>
            </nav>

            <h1 class="mb-5 text-2xl font-bold text-gray-900 dark:text-white">
                Checkout
            </h1>

            @if (session('error'))
                <div class="mb-5 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-600 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[1fr_360px]">

                {{-- LEFT CONTENT --}}
                <div class="space-y-5">

                    {{-- ALAMAT --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold text-gray-900 dark:text-white">Alamat Pengiriman</h2>
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                        Utama
                                    </span>
                                </div>
                                <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-300">
                                    {{ auth()->user()->name }} - Alamat belum diatur. Pesanan akan diproses sesuai data akun.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- TOKO + PRODUK --}}
                    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-store text-green-600 dark:text-green-400"></i>
                                <h2 class="font-bold text-gray-900 dark:text-white">Belanjain Store</h2>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="flex gap-4">
                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-900">
                                    @if ($product->gambar)
                                        <img src="{{ asset('storage/' . $product->gambar) }}"
                                             alt="{{ $product->nama_barang }}"
                                             class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-gray-300 dark:text-gray-700">
                                            <i class="fa-regular fa-image text-3xl"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="line-clamp-2 font-semibold leading-6 text-gray-900 dark:text-white">
                                        {{ $product->nama_barang }}
                                    </h3>

                                    <p class="mt-2 text-lg font-extrabold text-gray-900 dark:text-white">
                                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        @if (strtolower($product->jenis_pembayaran) === 'cod')
                                            <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-bold text-green-700 dark:bg-green-950 dark:text-green-300">
                                                <i class="fa-solid fa-motorcycle mr-1"></i> COD
                                            </span>
                                        @elseif (strtolower($product->jenis_pembayaran) === 'transfer')
                                            <span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                                <i class="fa-solid fa-building-columns mr-1"></i> Transfer
                                            </span>
                                        @else
                                            <span class="rounded-md bg-purple-50 px-2 py-1 text-xs font-bold text-purple-700 dark:bg-purple-950 dark:text-purple-300">
                                                <i class="fa-solid fa-credit-card mr-1"></i> COD & Transfer
                                            </span>
                                        @endif

                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            Stok {{ $product->stok }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- JUMLAH --}}
                            <div class="mt-5 flex flex-col gap-3 border-t border-gray-100 pt-5 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">Jumlah Pesanan</p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Maksimal {{ $product->stok }} produk.</p>
                                </div>

                                <div class="flex items-center overflow-hidden rounded-xl border border-gray-300 dark:border-gray-700">
                                    <button type="button" id="btn-minus"
                                        class="flex h-10 w-10 items-center justify-center text-lg font-bold text-gray-500 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                                        −
                                    </button>

                                    <input type="number" id="qty-display" value="{{ $qty }}" min="1" max="{{ $product->stok }}" readonly
                                        class="h-10 w-14 border-0 bg-white p-0 text-center text-sm font-bold text-gray-900 focus:ring-0 dark:bg-gray-950 dark:text-white">

                                    <button type="button" id="btn-plus"
                                        class="flex h-10 w-10 items-center justify-center text-lg font-bold text-gray-500 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-900 dark:hover:text-green-400">
                                        +
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PENGIRIMAN & PEMBAYARAN --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <h2 class="font-bold text-gray-900 dark:text-white">Pengiriman & Pembayaran</h2>

                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-truck-fast text-green-600 dark:text-green-400"></i>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white">Pengiriman</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Diproses oleh toko</p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                                <div class="flex items-center gap-3">
                                    <i class="fa-solid fa-wallet text-blue-600 dark:text-blue-400"></i>
                                    <div>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white">Pembayaran</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $product->jenis_pembayaran }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- RIGHT SUMMARY --}}
                <div class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-950">
                        <h2 class="font-bold text-gray-900 dark:text-white">Ringkasan Belanja</h2>

                        <div class="mt-5 space-y-3">
                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Total Harga</span>
                                <span>Rp{{ number_format($product->harga, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Total Barang</span>
                                <span id="summary-qty">{{ $qty }} barang</span>
                            </div>

                            <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                                <span>Biaya Layanan</span>
                                <span>Rp0</span>
                            </div>
                        </div>

                        <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-gray-900 dark:text-white">Total Tagihan</span>
                                <span class="text-xl font-extrabold text-gray-900 dark:text-white" id="summary-total">
                                    Rp{{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('pembeli.checkout.store') }}" method="POST" class="mt-5">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="qty" id="qty-input" value="{{ $qty }}">

                            <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-green-700">
                                <i class="fa-solid fa-check"></i>
                                Bayar Sekarang
                            </button>

                            <a href="{{ route('pembeli.products.show', $product->id) }}"
                                class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-green-600 px-5 py-3 text-sm font-bold text-green-600 transition hover:bg-green-50 dark:hover:bg-green-950/30">
                                <i class="fa-solid fa-arrow-left"></i>
                                Kembali ke Produk
                            </a>
                        </form>

                        <p class="mt-4 text-xs leading-5 text-gray-500 dark:text-gray-400">
                            Dengan melanjutkan pembayaran, kamu menyetujui proses pemesanan di Belanjain.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const harga = {{ $product->harga }};
        const maxStok = {{ $product->stok }};
        const qtyDisplay = document.getElementById('qty-display');
        const qtyInput = document.getElementById('qty-input');
        const summaryQty = document.getElementById('summary-qty');
        const summaryTotal = document.getElementById('summary-total');

        function formatRupiah(angka) {
            return 'Rp' + angka.toLocaleString('id-ID');
        }

        function updateSummary() {
            const qty = parseInt(qtyDisplay.value);
            qtyInput.value = qty;
            summaryQty.textContent = qty + ' barang';
            summaryTotal.textContent = formatRupiah(harga * qty);
        }

        document.getElementById('btn-plus').addEventListener('click', () => {
            let val = parseInt(qtyDisplay.value);
            if (val < maxStok) {
                qtyDisplay.value = val + 1;
                updateSummary();
            }
        });

        document.getElementById('btn-minus').addEventListener('click', () => {
            let val = parseInt(qtyDisplay.value);
            if (val > 1) {
                qtyDisplay.value = val - 1;
                updateSummary();
            }
        });
    </script>
</x-pembeli-layout>
