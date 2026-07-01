<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

    event(new Registered($user = User::create($validated)));

    // Do not auto-login after registration. Redirect user to the login page so
    // they can authenticate manually (and follow any email verification flow).
    $this->redirect(route('login', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex">
    <!-- Left Side - Hero Section -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 relative overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
        
        <!-- Content -->
        <div class="relative z-10 flex flex-col justify-center px-12 py-8 text-white w-full text-center">
            <!-- Hero Text Section (tanpa logo) -->
            <div class="mb-8">
                <h1 class="text-5xl font-bold text-yellow-400 mb-4 leading-tight">
                    Yuk, Daftar Sekarang!
                </h1>
                <p class="text-xl text-blue-100 leading-relaxed">
                    Daftarkan diri Anda sekarang untuk memulai pendaftaran program magang dan bergabung dengan PLN Nusantara Power.
                </p>
            </div>
            
            <!-- Main Illustration (diperbesar) -->
            <div class="flex-1 flex items-center justify-center">
                <div class="relative max-w-lg w-full">
                    <!-- Main Image (diperbesar) -->
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 shadow-xl border border-white/20">
                        <img src="{{ asset('images/loginregisterlogo.png') }}" 
                             alt="Register Illustration" 
                             class="w-full h-auto rounded-xl shadow-lg">
                    </div>
                    
                    <!-- Floating Icons -->
                    <div class="absolute -top-4 -right-4 w-16 h-16 bg-yellow-400 rounded-xl flex items-center justify-center shadow-lg animate-bounce">
                        <svg class="w-8 h-8 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    
                    <div class="absolute -bottom-4 -left-4 w-12 h-12 bg-green-400 rounded-lg flex items-center justify-center shadow-lg animate-pulse">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side - Register Form -->
    <div class="w-full lg:w-1/2 flex flex-col bg-gray-50">
        <!-- Mobile Hero Section (visible on small screens) -->
        <div class="lg:hidden bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 text-white text-center py-6 px-6">
            <h1 class="text-2xl font-bold text-yellow-400 mb-3">
                Yuk, Daftar Sekarang!
            </h1>
            <p class="text-blue-100 text-sm">
                Daftarkan diri Anda sekarang untuk memulai pendaftaran program magang dan bergabung dengan PLN Nusantara Power.
            </p>
            <!-- Mobile Image -->
            <div class="mt-4 flex justify-center">
                <div class="w-48 bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <img src="{{ asset('images/loginregisterlogo.png') }}" 
                         alt="Register Illustration" 
                         class="w-full h-auto rounded-lg">
                </div>
            </div>
        </div>

        <!-- Header -->
        <div class="flex justify-between items-center p-4 lg:p-6 bg-white shadow-sm">
            <div class="flex items-center space-x-4">
                <!-- Logo PLN diperbesar tanpa card putih -->
                <img src="{{ asset('images/pln_logo.png') }}" 
                     alt="PLN Logo" 
                     class="w-16 h-16 object-contain drop-shadow-md">
                <div>
                    <div class="font-bold text-blue-600 text-xl">PLN</div>
                    <div class="text-blue-400 text-base">Nusantara Power</div>
                </div>
            </div>
            <a href="{{ route('login') }}" class="bg-blue-100 hover:bg-blue-200 text-blue-600 px-4 py-2 rounded-full font-semibold transition-colors text-sm">
                ← Masuk
            </a>
        </div>

        <!-- Register Form Container -->
        <div class="flex-1 flex items-center justify-center p-4 lg:p-8">
            <!-- Form Card -->
            <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-6 lg:p-8 border border-gray-100">
                <div class="mb-6 text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Daftar</h2>
                    <p class="text-gray-600 text-sm">Silakan lengkapi data diri Anda untuk mendaftar.</p>
                </div>

                <form wire:submit="register" class="space-y-5">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input wire:model="name" 
                                   id="name" 
                                   type="text" 
                                   name="name" 
                                   required 
                                   autofocus 
                                   autocomplete="name"
                                   class="w-full pl-10 pr-3 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-gray-800 placeholder-gray-500 text-sm"
                                   placeholder="Masukkan nama lengkap Anda">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </div>
                            <input wire:model="email" 
                                   id="email" 
                                   type="email" 
                                   name="email" 
                                   required 
                                   autocomplete="username"
                                   class="w-full pl-10 pr-3 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-gray-800 placeholder-gray-500 text-sm"
                                   placeholder="Masukkan email Anda">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input wire:model="password" 
                                   id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full pl-10 pr-3 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-gray-800 placeholder-gray-500 text-sm"
                                   placeholder="Masukkan password Anda">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <input wire:model="password_confirmation" 
                                   id="password_confirmation" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full pl-10 pr-3 py-3 bg-gray-50 border-2 border-gray-200 rounded-lg focus:bg-white focus:border-blue-500 focus:outline-none transition-all text-gray-800 placeholder-gray-500 text-sm"
                                   placeholder="Konfirmasi password Anda">
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Register Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-3 px-6 rounded-lg transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 border-0">
                        <span class="flex items-center justify-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Daftar
                        </span>
                    </button>

                    <!-- Register Link -->
                    <div class="text-center pt-3 border-t border-gray-200">
                        <span class="text-gray-600 text-sm">Sudah punya akun? </span>
                        <a href="{{ route('login') }}" 
                           wire:navigate 
                           class="text-blue-600 hover:text-blue-800 font-semibold transition-colors underline decoration-2 underline-offset-2 text-sm">
                            Masuk di sini
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>