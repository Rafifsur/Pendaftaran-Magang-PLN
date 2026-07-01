<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Toast notification: listens for Livewire event 'profile-updated' -->
            <div x-data="{ shown:false, base:'User berhasil diperbaharui', name:'', animateName:false, show(n){ this.name = n || ''; this.animateName = true; this.shown = true; setTimeout(()=> this.animateName = false, 800); setTimeout(()=> this.shown = false, 3000); } }"
                 x-on:profile-updated.window="show($event.detail.name)"
                 x-show.transition.opacity.duration.300ms="shown"
                 x-cloak
                 class="fixed top-6 left-1/2 z-50 -translate-x-1/2">
                <div class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-md flex items-center gap-4">
                    <div class="flex-shrink-0">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm">
                        <div x-text="base"></div>
                        <div class="font-semibold text-white/90"
                             :class="{'animate-pulse': animateName }"
                             x-text="name"></div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <a href="{{ auth()->user() && auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    {{ __('Kembali ke Dashboard') }}
                </a>
            </div>

            <!-- Profile Information -->
            <div class="p-4 sm:p-8 bg-white shadow-lg rounded-2xl">
                <div class="max-w-xl">
                    <header class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            {{ __('Informasi Profile') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __("Perbarui informasi profil dan alamat email akun Anda.") }}
                        </p>
                    </header>

                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-4 sm:p-8 bg-white shadow-lg rounded-2xl">
                <div class="max-w-xl">
                    <header class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            {{ __('Perbarui Password') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.') }}
                        </p>
                    </header>

                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="p-4 sm:p-8 bg-white shadow-lg rounded-2xl">
                <div class="max-w-xl">
                    <header class="mb-6">
                        <h2 class="text-2xl font-bold text-red-600 flex items-center">
                            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    <path fill-rule="evenodd" d="M10 5a2 2 0 00-2 2v6a2 2 0 104 0V7a2 2 0 00-2-2zM8 7v6h4V7H8z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            {{ __('Hapus Akun') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi apa pun yang ingin Anda simpan.') }}
                        </p>
                    </header>

                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
