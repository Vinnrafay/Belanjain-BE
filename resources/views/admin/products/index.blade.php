<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Manajemen Produk</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Kelola katalog produk toko Belanjain.</p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                <i class="fa-solid fa-plus text-sm"></i>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f3f4f5] py-6 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/50 dark:text-green-300">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- TOOLBAR --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-3 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-400 md:w-96">
                        <i class="fa-solid fa-magnifying-glass text-green-600 dark:text-green-400"></i>
                        <span class="truncate">Cari nama produk</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button"
                                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            <i class="fa-solid fa-filter text-gray-400"></i>
                            Filter
                        </button>

                        <button type="button"
                                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            <i class="fa-solid fa-arrow-down-wide-short text-gray-400"></i>
                            Urutkan
                        </button>
                    </div>
                </div>
            </div>

            {{-- PRODUCT GRID --}}
            @forelse($products as $product)
                @if($loop->first)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5">
                @endif

                <div class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-green-200 hover:shadow-md dark:border-gray-800 dark:bg-gray-900 dark:hover:border-green-900">
                    <div class="relative aspect-square bg-gray-100 dark:bg-gray-800">
                        @if($product->gambar)
                            <img src="{{ Storage::url($product->gambar) }}"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-400">
                                <i class="fa-regular fa-image text-4xl"></i>
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-green-600 px-2.5 py-1 text-xs font-semibold text-white">
                            <i class="fa-solid fa-store text-[10px]"></i>
                            Produk
                        </span>
                    </div>

                    <div class="space-y-3 p-4">
                        <div>
                            <h3 class="line-clamp-2 min-h-[40px] text-sm font-semibold leading-5 text-gray-900 dark:text-white">
                                {{ $product->nama_barang }}
                            </h3>

                            <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold
                                {{ $product->stok > 0
                                    ? 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300'
                                    : 'bg-red-50 text-red-700 dark:bg-red-950 dark:text-red-300' }}">
                                <i class="fa-solid {{ $product->stok > 0 ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                {{ $product->stok }} stok
                            </span>

                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                <i class="fa-solid fa-credit-card"></i>
                                {{ $product->jenis_pembayaran }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-orange-50 px-3 py-2 text-sm font-semibold text-orange-700 transition hover:bg-orange-100 dark:bg-orange-950 dark:text-orange-300">
                                <i class="fa-solid fa-pen text-xs"></i>
                                Edit
                            </a>

                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:bg-red-950 dark:text-red-300">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if($loop->last)
                    </div>
                @endif
            @empty
                <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                        <i class="fa-solid fa-box-open text-2xl"></i>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900 dark:text-white">Belum ada produk</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai tambahkan produk pertama ke katalog toko.</p>
                    <a href="{{ route('admin.products.create') }}"
                       class="mt-5 inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                        <i class="fa-solid fa-plus text-sm"></i>
                        Tambah Produk
                    </a>
                </div>
            @endforelse

            @if($products->hasPages())
                <div class="rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    {{ $products->links() }}
                </div>
            @endif

        </div>
    </div>
</x-admin-layout>
