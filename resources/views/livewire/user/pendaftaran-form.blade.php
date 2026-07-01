<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-yellow-50 font-sans antialiased">
    <!-- Enhanced Animated Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-8 -right-8 w-96 h-96 bg-blue-200/20 rounded-full mix-blend-multiply filter blur-2xl animate-float-slow"></div>
        <div class="absolute -bottom-12 -left-8 w-96 h-96 bg-blue-300/15 rounded-full mix-blend-multiply filter blur-2xl animate-float-slow animation-delay-4000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-yellow-200/10 rounded-full mix-blend-multiply filter blur-2xl animate-float-slow animation-delay-8000"></div>
        
        <!-- Additional animated elements -->
        <div class="absolute top-1/4 right-1/4 w-4 h-4 bg-blue-400/20 rounded-full animate-ping animation-delay-1000"></div>
        <div class="absolute bottom-1/3 left-1/5 w-3 h-3 bg-blue-300/30 rounded-full animate-ping animation-delay-3000"></div>
        <div class="absolute top-2/3 right-1/5 w-2 h-2 bg-yellow-400/20 rounded-full animate-ping animation-delay-5000"></div>
    </div>

    <!-- Loading Overlay - Enhanced Like About Page -->
    <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 1500)" class="relative z-10">
        <div x-show="loading"
             x-transition:leave="transition-all ease-in-out duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-black z-50 flex items-center justify-center">
            <div class="text-center text-white">
                <div class="animate-spin rounded-full h-20 w-20 border-t-4 border-yellow-400 mx-auto mb-6"></div>
                <div class="flex items-center justify-center mb-4">
                    <img src="{{ asset('images/pln_logo.png') }}" alt="PLN Logo" class="w-16 h-16 mr-4 animate-pulse">
                    <div>
                        <div class="text-2xl font-bold animate-fade-in">PLN Nusantara Power</div>
                        <div class="text-sm text-yellow-300 animate-fade-in-delay">Formulir Pendaftaran Magang</div>
                    </div>
                </div>
                <div class="text-sm opacity-70 animate-fade-in-slow">Memuat formulir pendaftaran...</div>
            </div>
        </div>

        <!-- Main Content -->
        <div x-show="!loading" 
             x-transition:enter="transition ease-out duration-1000 delay-200"
             x-transition:enter-start="opacity-0 transform translateY(20px)"
             x-transition:enter-end="opacity-100 transform translateY(0)"
             class="flex-1 py-8 relative z-10">
            
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Simple Page Title -->
                <div data-aos="fade-down" 
                     data-aos-duration="800"
                     class="text-center mb-12">
                    @if($sudahMendaftar)
                        <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-green-600 via-green-700 to-green-800 bg-clip-text text-transparent mb-4 animate-text-glow">
                            Status Pendaftaran
                        </h1>
                        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                            Anda sudah terdaftar dalam program magang di 
                            <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-800">PT PLN Nusantara Power</span>
                        </p>
                    @else
                        <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 bg-clip-text text-transparent mb-4 animate-text-glow">
                            {{ $pendaftaranId ? 'Edit Pendaftaran Magang' : 'Pendaftaran Magang' }}
                        </h1>
                        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                            Lengkapi formulir di bawah ini untuk mendaftar program magang di 
                            <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-800">PT PLN Nusantara Power</span>
                        </p>
                    @endif
                </div>

                @if($sudahMendaftar)
                    <!-- Status Pendaftaran Card -->
                    <div data-aos="fade-up" 
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-green-100/30 relative overflow-hidden group hover:shadow-3xl transition-all duration-500 max-w-3xl mx-auto">
                        <!-- Card Background Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 via-green-600/5 to-transparent"></div>
                        
                        <div class="flex items-center mb-8 relative z-10">
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-green-500 via-green-600 to-green-700 rounded-2xl mr-6 shadow-xl">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-green-800 mb-1">Pendaftaran Sudah Terdaftar</h2>
                                <p class="text-green-600">Informasi pendaftaran Anda</p>
                            </div>
                        </div>

                        <div class="space-y-6 relative z-10">
                            <!-- Info Pendaftaran -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gray-50/80 backdrop-blur-sm rounded-xl p-4">
                                    <label class="text-sm font-bold text-gray-700 mb-2 block">Nama Lengkap</label>
                                    <p class="text-gray-800 font-medium">{{ $pendaftaranExisting->nama_lengkap ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50/80 backdrop-blur-sm rounded-xl p-4">
                                    <label class="text-sm font-bold text-gray-700 mb-2 block">Email</label>
                                    <p class="text-gray-800 font-medium">{{ $pendaftaranExisting->email ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50/80 backdrop-blur-sm rounded-xl p-4">
                                    <label class="text-sm font-bold text-gray-700 mb-2 block">Institusi</label>
                                    <p class="text-gray-800 font-medium">{{ $pendaftaranExisting->institusi ?? '-' }}</p>
                                </div>
                                <div class="bg-gray-50/80 backdrop-blur-sm rounded-xl p-4">
                                    <label class="text-sm font-bold text-gray-700 mb-2 block">Status Permohonan</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        @if($pendaftaranExisting->status_permohonan == 'Diterima') bg-green-100 text-green-800
                                        @elseif($pendaftaranExisting->status_permohonan == 'Ditolak') bg-red-100 text-red-800
                                        @elseif($pendaftaranExisting->status_permohonan == 'Proses') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ $pendaftaranExisting->status_permohonan ?? 'Pending' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                                <button wire:click="cekPendaftaran" 
                                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl group">
                                    <span class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                        Cek Detail Pendaftaran
                                    </span>
                                </button>
                                <a href="{{ route('dashboard') }}" 
                                   class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-xl hover:shadow-2xl group text-center">
                                    <span class="flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                        Kembali ke Dashboard
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else

                <!-- Form -->
                <form wire:submit.prevent="save" class="space-y-12">
                    <!-- Data Pribadi -->
                    <div data-aos="fade-up" 
                         data-aos-delay="100"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-blue-100/30 relative overflow-hidden group hover:shadow-3xl transition-all duration-500">
                        <!-- Card Background Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <div class="flex items-center mb-8 relative z-10">
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-2xl mr-6 shadow-xl animate-bounce-gentle">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-blue-800 mb-1">Data Pribadi</h2>
                                <p class="text-blue-600">Informasi personal Anda</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2 group/input">
                                <label for="nama_lengkap" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="nama_lengkap"
                                           wire:model="nama_lengkap" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium placeholder-gray-500 group-hover/input:bg-white"
                                           placeholder="Masukkan nama lengkap Anda">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('nama_lengkap')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="group/input">
                                <label for="email" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="email" 
                                           id="email"
                                           wire:model="email" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium placeholder-gray-500 group-hover/input:bg-white"
                                           placeholder="contoh@email.com">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('email')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nomor HP -->
                            <div class="group/input">
                                <label for="nomor_hp" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Nomor HP <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="tel" 
                                           id="nomor_hp"
                                           wire:model="nomor_hp" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium placeholder-gray-500 group-hover/input:bg-white"
                                           placeholder="08xxxxxxxxxx">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('nomor_hp')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Data Institusi -->
                    <div data-aos="fade-up" 
                         data-aos-delay="200"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-blue-100/30 relative overflow-hidden group hover:shadow-3xl transition-all duration-500">
                        <!-- Card Background Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <div class="flex items-center mb-8 relative z-10">
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-2xl mr-6 shadow-xl animate-bounce-gentle animation-delay-1000">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-blue-800 mb-1">Data Institusi</h2>
                                <p class="text-blue-600">Informasi akademik Anda</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                            <!-- Institusi -->
                            <div class="group/input">
                                <label for="institusi" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Institusi/Universitas <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="institusi"
                                           wire:model="institusi" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium placeholder-gray-500 group-hover/input:bg-white"
                                           placeholder="Nama institusi/universitas">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    </div>
                                </div>
                                @error('institusi')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Jurusan -->
                            <div class="group/input">
                                <label for="jurusan" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Jurusan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="jurusan"
                                           wire:model="jurusan" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium placeholder-gray-500 group-hover/input:bg-white"
                                           placeholder="Nama jurusan">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('jurusan')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Periode Magang -->
                    <div data-aos="fade-up" 
                         data-aos-delay="300"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-blue-100/30 relative overflow-hidden group hover:shadow-3xl transition-all duration-500">
                        <!-- Card Background Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <div class="flex items-center mb-8 relative z-10">
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-700 via-blue-800 to-blue-900 rounded-2xl mr-6 shadow-xl animate-bounce-gentle animation-delay-2000">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 8h6M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-blue-800 mb-1">Periode Magang</h2>
                                <p class="text-blue-600">Waktu pelaksanaan magang</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                            <!-- Tanggal Masuk -->
                            <div class="group/input">
                                <label for="tanggal_masuk" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Tanggal Masuk
                                </label>
                                <div class="relative">
                                    <input type="date" 
                                           id="tanggal_masuk"
                                           wire:model="tanggal_masuk" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium group-hover/input:bg-white cursor-pointer"
                                           min="{{ date('Y-m-d') }}"
                                           onclick="this.showPicker()">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 8h6M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('tanggal_masuk')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tanggal Keluar -->
                            <div class="group/input">
                                <label for="tanggal_keluar" class="block text-sm font-bold text-gray-700 mb-3 group-hover/input:text-blue-600 transition-colors duration-300">
                                    Tanggal Keluar
                                </label>
                                <div class="relative">
                                    <input type="date" 
                                           id="tanggal_keluar"
                                           wire:model="tanggal_keluar" 
                                           class="w-full px-6 py-4 border-2 border-blue-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 hover:border-blue-300 bg-white/80 backdrop-blur-sm text-gray-800 font-medium group-hover/input:bg-white cursor-pointer"
                                           min="{{ date('Y-m-d') }}"
                                           onclick="this.showPicker()">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-6 pointer-events-none">
                                        <svg class="w-6 h-6 text-gray-400 group-hover/input:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 8h6M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('tanggal_keluar')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Upload Dokumen -->
                    <div data-aos="fade-up" 
                         data-aos-delay="400"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-blue-100/30 relative overflow-hidden group hover:shadow-3xl transition-all duration-500">
                        <!-- Card Background Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <div class="flex items-center mb-8 relative z-10">
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-400 via-yellow-500 to-yellow-600 rounded-2xl mr-6 shadow-xl animate-bounce-gentle animation-delay-3000">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-3xl font-bold text-blue-800 mb-1">Upload Dokumen</h2>
                                <p class="text-blue-600">Dokumen pendukung aplikasi</p>
                            </div>
                        </div>
                        
                        <div class="space-y-10 relative z-10">
                            <!-- Surat Pengantar KP -->
                            <div class="group/upload">
                                <label for="surat_pengantar_kp" class="block text-sm font-bold text-gray-700 mb-4 group-hover/upload:text-blue-600 transition-colors duration-300">
                                    Surat Pengantar KP <span class="text-red-500">*</span>
                                </label>
                                
                                @if(!$surat_pengantar_kp)
                                    <!-- Enhanced Upload Area -->
                                    <div class="border-3 border-dashed border-blue-300 rounded-3xl p-12 text-center hover:border-blue-400 hover:bg-gradient-to-br hover:from-blue-50/50 hover:to-blue-100/30 transition-all duration-500 group-hover/upload:scale-105 cursor-pointer relative overflow-hidden">
                                        <input type="file" 
                                               id="surat_pengantar_kp"
                                               wire:model="surat_pengantar_kp" 
                                               accept=".pdf"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        
                                        <div class="relative z-0">
                                            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 rounded-2xl flex items-center justify-center mb-6 group-hover/upload:animate-bounce">
                                                <svg class="w-10 h-10 text-blue-600" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <div class="space-y-3">
                                                <p class="text-xl font-bold text-gray-700 group-hover/upload:text-blue-600 transition-colors duration-300">
                                                    <span class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Klik untuk upload</span>
                                                    atau drag and drop
                                                </p>
                                                <p class="text-gray-500 font-medium">PDF (maksimal 2MB)</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Enhanced File Preview -->
                                    <div class="bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 border-2 border-blue-300 rounded-3xl p-8 transition-all duration-500 animate-slideInUp shadow-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-6">
                                                <div class="flex-shrink-0">
                                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-2xl flex items-center justify-center animate-pulse shadow-xl">
                                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-bold text-blue-800 animate-slideInLeft mb-1">
                                                        {{ $surat_pengantar_kp->getClientOriginalName() }}
                                                    </h4>
                                                    <p class="text-sm text-blue-600 animate-slideInLeft animation-delay-200 font-medium">
                                                        {{ number_format($surat_pengantar_kp->getSize() / 1024, 2) }} KB
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <div class="animate-checkmark">
                                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <button type="button" 
                                                        wire:click="$set('surat_pengantar_kp', null)"
                                                        class="w-10 h-10 bg-red-500 text-white rounded-full hover:bg-red-600 transition-all duration-300 hover:scale-110 transform shadow-lg flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Enhanced Progress Bar -->
                                        <div class="mt-6">
                                            <div class="bg-blue-200 rounded-full h-3 overflow-hidden shadow-inner">
                                                <div class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 h-full rounded-full animate-progressBar shadow-lg" style="width: 100%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                @error('surat_pengantar_kp')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kartu Identitas -->
                            <div class="group/upload">
                                <label for="kartu_identitas" class="block text-sm font-bold text-gray-700 mb-4 group-hover/upload:text-blue-600 transition-colors duration-300">
                                    Kartu Identitas (KTP/SIM/Kartu Mahasiswa) <span class="text-red-500">*</span>
                                </label>
                                
                                @if(!$kartu_identitas)
                                    <!-- Upload Area -->
                                    <div class="border-3 border-dashed border-blue-300 rounded-3xl p-12 text-center hover:border-blue-400 hover:bg-gradient-to-br hover:from-blue-50/50 hover:to-blue-100/30 transition-all duration-500 group-hover/upload:scale-105 cursor-pointer relative overflow-hidden">
                                        <input type="file" 
                                               id="kartu_identitas"
                                               wire:model="kartu_identitas" 
                                               accept=".pdf,.jpeg,.jpg,.png"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        
                                        <div class="relative z-0">
                                            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 rounded-2xl flex items-center justify-center mb-6 group-hover/upload:animate-bounce">
                                                <svg class="w-10 h-10 text-blue-600" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <div class="space-y-3">
                                                <p class="text-xl font-bold text-gray-700 group-hover/upload:text-blue-600 transition-colors duration-300">
                                                    <span class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Klik untuk upload</span>
                                                    atau drag and drop
                                                </p>
                                                <p class="text-gray-500 font-medium">PDF, JPG, PNG (maksimal 2MB)</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Enhanced File Preview -->
                                    <div class="bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 border-2 border-blue-300 rounded-3xl p-8 transition-all duration-500 animate-slideInUp shadow-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-6">
                                                <div class="flex-shrink-0">
                                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-2xl flex items-center justify-center animate-pulse shadow-xl">
                                                        @if($kartu_identitas && in_array($kartu_identitas->getClientOriginalExtension(), ['jpg', 'jpeg', 'png']))
                                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                            </svg>
                                                        @else
                                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-bold text-blue-800 animate-slideInLeft mb-1">
                                                        {{ $kartu_identitas->getClientOriginalName() }}
                                                    </h4>
                                                    <p class="text-sm text-blue-600 animate-slideInLeft animation-delay-200 font-medium">
                                                        {{ number_format($kartu_identitas->getSize() / 1024, 2) }} KB
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <div class="animate-checkmark">
                                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <button type="button" 
                                                        wire:click="$set('kartu_identitas', null)"
                                                        class="w-10 h-10 bg-red-500 text-white rounded-full hover:bg-red-600 transition-all duration-300 hover:scale-110 transform shadow-lg flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Enhanced Progress Bar -->
                                        <div class="mt-6">
                                            <div class="bg-blue-200 rounded-full h-3 overflow-hidden shadow-inner">
                                                <div class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 h-full rounded-full animate-progressBar shadow-lg" style="width: 100%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                @error('kartu_identitas')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- CV -->
                            <div class="group/upload">
                                <label for="cv" class="block text-sm font-bold text-gray-700 mb-4 group-hover/upload:text-blue-600 transition-colors duration-300">
                                    CV (Opsional)
                                </label>
                                
                                @if(!$cv)
                                    <!-- Upload Area -->
                                    <div class="border-3 border-dashed border-blue-300 rounded-3xl p-12 text-center hover:border-blue-400 hover:bg-gradient-to-br hover:from-blue-50/50 hover:to-blue-100/30 transition-all duration-500 group-hover/upload:scale-105 cursor-pointer relative overflow-hidden">
                                        <input type="file" 
                                               id="cv"
                                               wire:model="cv" 
                                               accept=".pdf"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        
                                        <div class="relative z-0">
                                            <div class="mx-auto w-20 h-20 bg-gradient-to-br from-blue-100 via-blue-200 to-blue-300 rounded-2xl flex items-center justify-center mb-6 group-hover/upload:animate-bounce">
                                                <svg class="w-10 h-10 text-blue-600" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <div class="space-y-3">
                                                <p class="text-xl font-bold text-gray-700 group-hover/upload:text-blue-600 transition-colors duration-300">
                                                    <span class="bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Klik untuk upload</span>
                                                    atau drag and drop
                                                </p>
                                                <p class="text-gray-500 font-medium">PDF (maksimal 2MB)</p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- File Preview -->
                                    <div class="bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 border-2 border-blue-300 rounded-3xl p-8 transition-all duration-500 animate-slideInUp shadow-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-6">
                                                <div class="flex-shrink-0">
                                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-2xl flex items-center justify-center animate-pulse shadow-xl">
                                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="flex-1">
                                                    <h4 class="text-lg font-bold text-blue-800 animate-slideInLeft mb-1">
                                                        {{ $cv->getClientOriginalName() }}
                                                    </h4>
                                                    <p class="text-sm text-blue-600 animate-slideInLeft animation-delay-200 font-medium">
                                                        {{ number_format($cv->getSize() / 1024, 2) }} KB
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <div class="animate-checkmark">
                                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <button type="button" 
                                                        wire:click="$set('cv', null)"
                                                        class="w-10 h-10 bg-red-500 text-white rounded-full hover:bg-red-600 transition-all duration-300 hover:scale-110 transform shadow-lg flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Progress Bar Animation -->
                                        <div class="mt-6">
                                            <div class="bg-blue-200 rounded-full h-3 overflow-hidden shadow-inner">
                                                <div class="bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 h-full rounded-full animate-progressBar shadow-lg" style="width: 100%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                @error('cv')
                                    <p class="mt-3 text-sm text-red-600 animate-shake bg-red-50 px-3 py-2 rounded-lg">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Submit Button -->
                    <div data-aos="fade-up" 
                         data-aos-delay="500"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 border border-blue-100/30 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500/5 via-blue-600/5 to-blue-700/5"></div>
                        
                        <div class="flex flex-col sm:flex-row gap-6 justify-end relative z-10">
                            <a href="{{ route('hasil') }}" 
                               class="px-10 py-4 border-2 border-gray-300 text-gray-700 rounded-2xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 text-center font-bold transform hover:scale-105 hover:-translate-y-1 shadow-lg hover:shadow-xl">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Batal
                            </a>
                            
                            <button type="submit" 
                                    wire:loading.attr="disabled"
                                    class="px-14 py-4 bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 text-white rounded-2xl hover:from-blue-700 hover:via-blue-800 hover:to-blue-900 focus:ring-4 focus:ring-blue-500/50 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed font-bold text-lg transform hover:scale-105 hover:-translate-y-1 shadow-xl hover:shadow-2xl">
                                <span wire:loading.remove wire:target="save" class="flex items-center justify-center">
                                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $pendaftaranId ? 'Update Pendaftaran' : 'Simpan Pendaftaran' }}
                                </span>
                                <span wire:loading wire:target="save" class="flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Scripts and Styles -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load AOS CSS
        const aosCSS = document.createElement('link');
        aosCSS.href = 'https://unpkg.com/aos@2.3.1/dist/aos.css';
        aosCSS.rel = 'stylesheet';
        document.head.appendChild(aosCSS);

        // Load AOS JS
        const aosJS = document.createElement('script');
        aosJS.src = 'https://unpkg.com/aos@2.3.1/dist/aos.js';
        aosJS.onload = function() {
            AOS.init({
                duration: 800,
                easing: 'ease-out',
                once: true,
                offset: 100
            });
        };
        document.head.appendChild(aosJS);

        // Enhanced Date Input Functionality
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            // Add click event to show picker
            input.addEventListener('click', function() {
                this.showPicker();
            });

            // Add focus event for better UX
            input.addEventListener('focus', function() {
                this.showPicker();
            });

            // Validate date selection
            input.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                
                if (this.id === 'tanggal_masuk') {
                    // Update minimum date for tanggal_keluar
                    const tanggalKeluar = document.getElementById('tanggal_keluar');
                    if (tanggalKeluar) {
                        tanggalKeluar.min = this.value;
                    }
                }
                
                // Add visual feedback for valid selection
                this.classList.add('border-green-300', 'bg-green-50');
                setTimeout(() => {
                    this.classList.remove('border-green-300', 'bg-green-50');
                }, 1000);
            });
        });
    });
    </script>

    <style>
    /* Enhanced Animations - Same as About page */
    @keyframes float-slow {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(1deg); }
        66% { transform: translate(-20px, 20px) rotate(-1deg); }
    }

    @keyframes bounce-gentle {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-5px) scale(1.02); }
    }

    @keyframes text-glow {
        0%, 100% { filter: brightness(1); }
        50% { filter: brightness(1.1); }
    }

    @keyframes fade-in {
        0% { opacity: 0; }
        100% { opacity: 1; }
    }

    @keyframes fade-in-delay {
        0% { opacity: 0; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    @keyframes fade-in-slow {
        0% { opacity: 0; }
        75% { opacity: 0; }
        100% { opacity: 1; }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    @keyframes slideInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideInLeft {
        0% { opacity: 0; transform: translateX(-20px); }
        100% { opacity: 1; transform: translateX(0); }
    }

    @keyframes checkmark {
        0% { opacity: 0; transform: scale(0); }
        50% { opacity: 1; transform: scale(1.2); }
        100% { opacity: 1; transform: scale(1); }
    }

    @keyframes progressBar {
        0% { width: 0%; }
        100% { width: 100%; }
    }

    /* Apply animations */
    .animate-float-slow { animation: float-slow 15s ease-in-out infinite; }
    .animate-bounce-gentle { animation: bounce-gentle 3s ease-in-out infinite; }
    .animate-text-glow { animation: text-glow 2s ease-in-out infinite; }
    .animate-fade-in { animation: fade-in 1s ease-out forwards; }
    .animate-fade-in-delay { animation: fade-in-delay 2s ease-out forwards; }
    .animate-fade-in-slow { animation: fade-in-slow 3s ease-out forwards; }
    .animate-shake { animation: shake 0.5s ease-in-out; }
    .animate-slideInUp { animation: slideInUp 0.6s ease-out forwards; }
    .animate-slideInLeft { animation: slideInLeft 0.6s ease-out forwards; }
    .animate-checkmark { animation: checkmark 0.6s ease-out forwards; }
    .animate-progressBar { animation: progressBar 1.5s ease-out forwards; }

    /* Animation delays */
    .animation-delay-200 { animation-delay: 200ms; }
    .animation-delay-400 { animation-delay: 400ms; }
    .animation-delay-1000 { animation-delay: 1s; }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-3000 { animation-delay: 3s; }
    .animation-delay-4000 { animation-delay: 4s; }
    .animation-delay-5000 { animation-delay: 5s; }
    .animation-delay-8000 { animation-delay: 8s; }

    /* Enhanced shadows */
    .shadow-3xl {
        box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
    }

    /* Backdrop blur support */
    .backdrop-blur-lg {
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }

    /* Custom scrollbar - Blue theme */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #dbeafe; }
    ::-webkit-scrollbar-thumb { 
        background: linear-gradient(135deg, #3b82f6, #1e40af); 
        border-radius: 10px; 
    }

    /* Smooth scroll */
    html { scroll-behavior: smooth; }
    </style>
</div>