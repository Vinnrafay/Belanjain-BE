<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}"
               class="flex h-10 w-10 items-center justify-center rounded-full text-gray-500 transition hover:bg-gray-100 hover:text-green-600 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-green-400">
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </a>

            <div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Produk</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Ubah informasi produk di toko Belanjain.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f3f4f5] py-6 dark:bg-gray-950">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- PRODUCT SUMMARY --}}
            <div class="mb-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                        <i class="fa-solid fa-box-open text-lg"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-green-600 dark:text-green-400">
                            Edit katalog produk
                        </p>
                        <h3 class="truncate text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $product->nama_barang }}
                        </h3>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

                    {{-- MAIN FORM --}}
                    <div class="space-y-5 lg:col-span-2">

                        {{-- INFORMASI PRODUK --}}
                        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                                <i class="fa-solid fa-pen-to-square text-green-600 dark:text-green-400"></i>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Informasi Produk</h3>
                            </div>

                            <div class="space-y-5 p-5">
                                <div>
                                    <label class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        <i class="fa-solid fa-tag text-xs text-green-600"></i>
                                        Nama Barang
                                    </label>
                                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}"
                                           class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 transition focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:focus:ring-green-950">
                                    @error('nama_barang')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        <i class="fa-solid fa-align-left text-xs text-green-600"></i>
                                        Deskripsi
                                    </label>
                                    <textarea name="deskripsi" rows="5"
                                              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 transition focus:border-green-500 focus:outline-none focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:focus:ring-green-950">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- HARGA & STOK --}}
                        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                                <i class="fa-solid fa-chart-simple text-orange-500"></i>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Harga & Stok</h3>
                            </div>

                            <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        <i class="fa-solid fa-rupiah-sign text-xs text-orange-500"></i>
                                        Harga
                                    </label>
                                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0"
                                           class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 transition focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:focus:ring-orange-950">
                                    @error('harga')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-1.5 flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                        <i class="fa-solid fa-boxes-stacked text-xs text-orange-500"></i>
                                        Stok
                                    </label>
                                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0"
                                           class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 transition focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:focus:ring-orange-950">
                                    @error('stok')
                                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- PEMBAYARAN --}}
                        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                                <i class="fa-solid fa-credit-card text-blue-600"></i>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Pembayaran</h3>
                            </div>

                            <div class="p-5">
                                <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Jenis Pembayaran
                                </label>
                                <select name="jenis_pembayaran"
                                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:focus:ring-blue-950">
                                    <option value="COD"      {{ old('jenis_pembayaran', $product->jenis_pembayaran) === 'COD'      ? 'selected' : '' }}>COD</option>
                                    <option value="Transfer" {{ old('jenis_pembayaran', $product->jenis_pembayaran) === 'Transfer' ? 'selected' : '' }}>Transfer</option>
                                    <option value="Keduanya" {{ old('jenis_pembayaran', $product->jenis_pembayaran) === 'Keduanya' ? 'selected' : '' }}>Keduanya</option>
                                </select>
                                @error('jenis_pembayaran')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- SIDE PANEL --}}
                    <div class="space-y-5">

                        {{-- GAMBAR --}}
                        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                                <i class="fa-solid fa-image text-pink-600"></i>
                                <h3 class="font-semibold text-gray-900 dark:text-white">Foto Produk</h3>
                            </div>

                            <div class="p-5">
                                @if($product->gambar)
                                    <img src="{{ Storage::url($product->gambar) }}"
                                         class="h-48 w-full rounded-xl border border-gray-200 object-cover dark:border-gray-700">
                                @else
                                    <div class="flex h-48 w-full items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 text-gray-400 dark:border-gray-700 dark:bg-gray-950">
                                        <i class="fa-regular fa-image text-3xl"></i>
                                    </div>
                                @endif

                                <label class="mt-4 mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Upload gambar baru
                                </label>
                                <input type="file" name="gambar" accept="image/*"
                                       class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 transition file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-green-700 hover:file:bg-green-100 dark:border-gray-700 dark:bg-gray-950 dark:text-gray-300 dark:file:bg-green-950 dark:file:text-green-300">
                                <p class="mt-2 text-xs text-gray-400">Kosongkan jika tidak ingin mengganti gambar.</p>

                                @error('gambar')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- ACTION --}}
                        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-700">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Update Produk
                            </button>

                            <a href="{{ route('admin.products.index') }}"
                               class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                <i class="fa-solid fa-xmark"></i>
                                Batal
                            </a>
                        </div>

                    </div>

                </div>
            </form>

        </div>
    </div>
</x-admin-layout>
