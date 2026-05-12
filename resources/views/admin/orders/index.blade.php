<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Daftar Pesanan</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola dan update status pesanan pembeli.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f3f4f5] py-6 dark:bg-black">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="flex items-center gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            {{-- SUMMARY --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-green-100 bg-white p-4 shadow-sm dark:border-green-900 dark:bg-gray-950">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Total Pesanan</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $orders->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-orange-100 bg-white p-4 shadow-sm dark:border-orange-900 dark:bg-gray-950">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-50 text-orange-600 dark:bg-orange-950 dark:text-orange-300">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Perlu Diproses</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">Cek daftar</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-white p-4 shadow-sm dark:border-blue-900 dark:bg-gray-950">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600 dark:bg-blue-950 dark:text-blue-300">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Status Pengiriman</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">Aktif</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-950">
                <div class="border-b border-gray-100 p-5 dark:border-gray-800">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-store text-green-600 dark:text-green-400"></i>
                                <h3 class="font-bold text-gray-900 dark:text-white">Pesanan Toko</h3>
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pantau pembayaran dan update proses pengiriman.</p>
                        </div>

                        <div class="flex gap-2 overflow-x-auto">
                            <button class="shrink-0 rounded-full bg-green-600 px-4 py-2 text-sm font-bold text-white">
                                Semua
                            </button>
                            <button class="shrink-0 rounded-full border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:text-gray-300">
                                Proses
                            </button>
                            <button class="shrink-0 rounded-full border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:text-gray-300">
                                Packing
                            </button>
                            <button class="shrink-0 rounded-full border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:border-green-500 hover:text-green-600 dark:border-gray-800 dark:text-gray-300">
                                Pengantaran
                            </button>
                        </div>
                    </div>
                </div>

                {{-- DESKTOP TABLE --}}
                <div class="hidden overflow-x-auto lg:block">
                    <table class="w-full min-w-[1000px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-900 dark:text-gray-400">
                            <tr>
                                <th class="px-5 py-3">Pesanan</th>
                                <th class="px-5 py-3">Pembeli</th>
                                <th class="px-5 py-3">Jumlah</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Pembayaran</th>
                                <th class="px-5 py-3">Pengiriman</th>
                                <th class="px-5 py-3 text-right">Update</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($orders as $order)
                                @php
                                    $latestStatus = $order->orderUpdates->last()?->status ?? 'Proses';
                                    $statusColor = match($latestStatus) {
                                        'Proses'      => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                        'Packing'     => 'bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300',
                                        'Pengantaran' => 'bg-orange-50 text-orange-700 dark:bg-orange-950 dark:text-orange-300',
                                        'Selesai'     => 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300',
                                        default       => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    };
                                @endphp

                                <tr class="transition hover:bg-green-50/50 dark:hover:bg-green-950/20">
                                    <td class="px-5 py-4">
                                        <div>
                                            <p class="font-semibold text-gray-900 dark:text-white">{{ $order->product->nama_barang }}</p>
                                            <p class="mt-1 text-xs text-gray-400">Order #{{ $loop->iteration }}</p>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-50 text-xs font-bold uppercase text-green-700 dark:bg-green-950 dark:text-green-300">
                                                {{ substr($order->user->name, 0, 1) }}
                                            </span>
                                            <span class="font-medium text-gray-900 dark:text-white">{{ $order->user->name }}</span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-4 text-gray-700 dark:text-gray-300">{{ $order->jumlah }} pcs</td>

                                    <td class="px-5 py-4 font-bold text-gray-900 dark:text-white">
                                        Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold
                                            {{ $order->status_pembayaran === 'Sudah Bayar'
                                                ? 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300'
                                                : 'bg-red-50 text-red-700 dark:bg-red-950 dark:text-red-300' }}">
                                            <i class="fa-solid {{ $order->status_pembayaran === 'Sudah Bayar' ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                                            {{ $order->status_pembayaran }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold {{ $statusColor }}">
                                            <i class="fa-solid fa-truck-fast"></i>
                                            {{ $latestStatus }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4">
                                        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex items-center justify-end gap-2">
                                            @csrf
                                            <select name="status"
                                                    class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:bg-black dark:text-gray-300">
                                                <option value="Proses"      {{ $latestStatus === 'Proses'      ? 'selected' : '' }}>Proses</option>
                                                <option value="Packing"     {{ $latestStatus === 'Packing'     ? 'selected' : '' }}>Packing</option>
                                                <option value="Pengantaran" {{ $latestStatus === 'Pengantaran' ? 'selected' : '' }}>Pengantaran</option>
                                                <option value="Selesai"     {{ $latestStatus === 'Selesai'     ? 'selected' : '' }}>Selesai</option>
                                            </select>

                                            <button type="submit"
                                                    class="rounded-xl bg-green-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-green-700">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                                            <i class="fa-solid fa-receipt text-2xl"></i>
                                        </div>
                                        <h3 class="mt-4 font-bold text-gray-900 dark:text-white">Belum ada pesanan</h3>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pesanan pembeli akan tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- MOBILE CARDS --}}
                <div class="space-y-3 p-4 lg:hidden">
                    @forelse($orders as $order)
                        @php
                            $latestStatus = $order->orderUpdates->last()?->status ?? 'Proses';
                            $statusColor = match($latestStatus) {
                                'Proses'      => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                'Packing'     => 'bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300',
                                'Pengantaran' => 'bg-orange-50 text-orange-700 dark:bg-orange-950 dark:text-orange-300',
                                'Selesai'     => 'bg-green-50 text-green-700 dark:bg-green-950 dark:text-green-300',
                                default       => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                            };
                        @endphp

                        <div class="rounded-2xl border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-bold text-gray-900 dark:text-white">{{ $order->product->nama_barang }}</p>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $order->user->name }} • {{ $order->jumlah }} pcs</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $statusColor }}">
                                    {{ $latestStatus }}
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Total</span>
                                <span class="font-bold text-gray-900 dark:text-white">Rp{{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>

                            <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-4 flex gap-2">
                                @csrf
                                <select name="status"
                                        class="min-w-0 flex-1 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:bg-black dark:text-gray-300">
                                    <option value="Proses"      {{ $latestStatus === 'Proses'      ? 'selected' : '' }}>Proses</option>
                                    <option value="Packing"     {{ $latestStatus === 'Packing'     ? 'selected' : '' }}>Packing</option>
                                    <option value="Pengantaran" {{ $latestStatus === 'Pengantaran' ? 'selected' : '' }}>Pengantaran</option>
                                    <option value="Selesai"     {{ $latestStatus === 'Selesai'     ? 'selected' : '' }}>Selesai</option>
                                </select>

                                <button type="submit" class="rounded-xl bg-green-600 px-4 py-2 text-sm font-bold text-white hover:bg-green-700">
                                    Update
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="px-6 py-14 text-center">
                            <i class="fa-solid fa-receipt text-3xl text-gray-300 dark:text-gray-700"></i>
                            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">Belum ada pesanan masuk.</p>
                        </div>
                    @endforelse
                </div>

                @if($orders->hasPages())
                    <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
