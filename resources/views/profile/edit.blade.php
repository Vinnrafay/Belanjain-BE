<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-50 text-green-600 dark:bg-green-950 dark:text-green-300">
                <i class="fa-regular fa-user text-base"></i>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                    Profile
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Kelola informasi akun Belanjain.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f3f4f5] py-6 dark:bg-gray-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

                {{-- ACCOUNT SIDEBAR --}}
                <div class="space-y-5">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-xl font-bold uppercase text-green-700 dark:bg-green-950 dark:text-green-300">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>

                            <div class="min-w-0">
                                <p class="truncate font-semibold text-gray-900 dark:text-white">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-green-50 p-4 text-sm text-green-800 dark:bg-green-950/40 dark:text-green-200">
                            <div class="flex items-start gap-2">
                                <i class="fa-solid fa-circle-check mt-0.5 text-green-600 dark:text-green-400"></i>
                                <p>Akun aktif dan bisa digunakan untuk mengelola toko.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        <div class="space-y-1">
                            <a href="#profile-info"
                               class="flex items-center gap-3 rounded-xl bg-green-50 px-3 py-2.5 text-sm font-semibold text-green-700 dark:bg-green-950 dark:text-green-300">
                                <i class="fa-regular fa-user w-4 text-center"></i>
                                Informasi Profile
                            </a>

                            <a href="#password"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 hover:text-green-600 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-green-400">
                                <i class="fa-solid fa-lock w-4 text-center"></i>
                                Password
                            </a>

                            <a href="#delete-account"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950">
                                <i class="fa-solid fa-triangle-exclamation w-4 text-center"></i>
                                Hapus Akun
                            </a>
                        </div>
                    </div>
                </div>

                {{-- FORMS --}}
                <div class="space-y-5 lg:col-span-2">

                    <div id="profile-info" class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                            <i class="fa-regular fa-address-card text-green-600 dark:text-green-400"></i>
                            <h3 class="font-semibold text-gray-900 dark:text-white">Informasi Profile</h3>
                        </div>

                        <div class="p-5">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div id="password" class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                        <div class="flex items-center gap-2 border-b border-gray-100 px-5 py-4 dark:border-gray-800">
                            <i class="fa-solid fa-lock text-blue-600 dark:text-blue-400"></i>
                            <h3 class="font-semibold text-gray-900 dark:text-white">Keamanan Akun</h3>
                        </div>

                        <div class="p-5">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    <div id="delete-account" class="rounded-2xl border border-red-100 bg-white shadow-sm dark:border-red-900 dark:bg-gray-900">
                        <div class="flex items-center gap-2 border-b border-red-100 px-5 py-4 dark:border-red-900">
                            <i class="fa-solid fa-triangle-exclamation text-red-600 dark:text-red-400"></i>
                            <h3 class="font-semibold text-gray-900 dark:text-white">Hapus Akun</h3>
                        </div>

                        <div class="p-5">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
