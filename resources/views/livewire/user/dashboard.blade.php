<div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)">
    <!-- Loading Screen -->
    <div x-show="loading"
         x-transition:leave="transition-all ease-in-out duration-500"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-black z-50 flex items-center justify-center">
        <div class="text-center text-white">
            <div class="animate-spin rounded-full h-20 w-20 border-t-4 border-yellow-400 mx-auto mb-6"></div>
            <div class="flex items-center justify-center mb-4">
                <img src="{{ asset('images/pln_logo.png') }}" alt="PLN Logo" class="w-16 h-16 mr-4 animate-pulse">
                <div>
                    <div class="text-2xl font-bold animate-fade-in">PLN Nusantara Power</div>
                    <div class="text-sm text-yellow-300 animate-fade-in-delay">Unit Pembangkitan Muara Tawar</div>
                </div>
            </div>
            <div class="text-sm opacity-70 animate-fade-in-slow">Memuat halaman utama...</div>
        </div>
    </div>

    <!-- Main Content -->
    <div x-show="!loading" 
         x-transition:enter="transition ease-out duration-500 delay-100"
         x-transition:enter-start="opacity-0 transform translateY(20px)"
         x-transition:enter-end="opacity-100 transform translateY(0)">
        
        <!-- Hero Section -->
        <section class="relative min-h-screen bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 overflow-hidden">
            <!-- Animated Background Particles -->
            <div class="absolute inset-0">
                <div class="absolute w-2 h-2 bg-white/20 rounded-full animate-float" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
                <div class="absolute w-1 h-1 bg-white/30 rounded-full animate-float" style="top: 40%; left: 80%; animation-delay: 2s;"></div>
                <div class="absolute w-3 h-3 bg-white/10 rounded-full animate-float" style="top: 60%; left: 20%; animation-delay: 4s;"></div>
                <div class="absolute w-1 h-1 bg-white/25 rounded-full animate-float" style="top: 80%; left: 70%; animation-delay: 6s;"></div>
                <div class="absolute w-2 h-2 bg-white/15 rounded-full animate-float" style="top: 30%; left: 90%; animation-delay: 3s;"></div>
            </div>
            
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
            
            <!-- Background Image -->
            <div class="absolute inset-0">
                <img src="{{ asset('images/background_pln.png') }}" alt="PLN Muara Tawar Power Plant" class="w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-br from-black/40 via-black/60 to-black/100"></div>
            </div>
            
            <!-- Hero Content -->
            <div class="relative z-10 flex items-center justify-center min-h-screen px-6 pt-20">
                <div class="text-center text-white max-w-5xl" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-8 leading-tight">
                        <span class="block text-white animate-fade-in-up" style="animation-delay: 0.2s;">Selamat Datang Di Website Magang</span>
                        <span class="block text-yellow-400 mt-2 animate-fade-in-up" style="animation-delay: 0.4s;">PT PLN Nusantara Power</span>
                        <span class="block text-white text-3xl md:text-4xl lg:text-5xl mt-4 animate-fade-in-up" style="animation-delay: 0.6s;">Muara Tawar</span>
                    </h1>
                    <p class="text-lg md:text-xl lg:text-2xl mb-10 text-blue-50 max-w-4xl mx-auto leading-relaxed animate-fade-in-up" style="animation-delay: 0.8s;">
                        Website portal bagi calon pemagang yang ingin mendaftar di PT PLN Nusantara Power UP Muara Tawar
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center animate-fade-in-up" style="animation-delay: 1s;">
                        @guest
                            <a href="{{ route('register') }}" class="group bg-yellow-400 text-blue-800 px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105">
                                <span class="flex items-center">
                                    Daftar Sekarang
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </a>
                        @else
                            <a href="{{ route('pendaftaran.create') }}" class="group bg-yellow-400 text-blue-800 px-8 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105">
                                <span class="flex items-center">
                                    Mulai Pendaftaran
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </a>
                        @endguest
                        <a href="#program" class="group bg-white/10 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all backdrop-blur-sm border border-white/30">
                            <span class="flex items-center">
                                Pelajari Program
                                <svg class="w-5 h-5 ml-2 group-hover:translate-y-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-pulse"></div>
                </div>
            </div>

            <!-- Wave Bottom -->
            <div class="absolute bottom-0 left-0 right-0">
                <svg viewBox="0 0 1200 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-20">
                    <path d="M0 120L50 110C100 100 200 80 300 70C400 60 500 60 600 65C700 70 800 80 900 85C1000 90 1100 90 1150 90L1200 90V120H1150C1100 120 1000 120 900 120C800 120 700 120 600 120C500 120 400 120 300 120C200 120 100 120 50 120H0Z" fill="white"/>
                </svg>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center group transform transition-all duration-500 hover:scale-110" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:shadow-xl transition-all duration-300 group-hover:rotate-3">
                            <div class="text-center">
                                <span class="text-3xl font-bold text-blue-600 block counter" data-target="500">0</span>
                                <span class="text-xs text-blue-400">+</span>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg mb-2">Alumni Magang</h3>
                        <p class="text-gray-600 text-sm">Peserta sukses</p>
                    </div>
                    
                    <div class="text-center group transform transition-all duration-500 hover:scale-110" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-gradient-to-br from-green-50 to-green-100 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:shadow-xl transition-all duration-300 group-hover:rotate-3">
                            <div class="text-center">
                                <span class="text-3xl font-bold text-green-600 block counter" data-target="15">0</span>
                                <span class="text-xs text-green-400">+</span>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg mb-2">Bidang Magang</h3>
                        <p class="text-gray-600 text-sm">Pilihan karir</p>
                    </div>
                    
                    <div class="text-center group transform transition-all duration-500 hover:scale-110" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:shadow-xl transition-all duration-300 group-hover:rotate-3">
                            <div class="text-center">
                                <span class="text-3xl font-bold text-yellow-600 block counter" data-target="6">0</span>
                                <span class="text-xs text-yellow-400"></span>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg mb-2">Bulan Program</h3>
                        <p class="text-gray-600 text-sm">Durasi magang</p>
                    </div>
                    
                    <div class="text-center group transform transition-all duration-500 hover:scale-110" data-aos="fade-up" data-aos-delay="400">
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:shadow-xl transition-all duration-300 group-hover:rotate-3">
                            <div class="text-center">
                                <span class="text-3xl font-bold text-purple-600 block counter" data-target="95">0</span>
                                <span class="text-xs text-purple-400">%</span>
                            </div>
                        </div>
                        <h3 class="font-bold text-gray-800 text-lg mb-2">Tingkat Kepuasan</h3>
                        <p class="text-gray-600 text-sm">Feedback positif</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section id="program" class="py-20 bg-gradient-to-br from-gray-50 to-blue-50 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-100 rounded-full opacity-20 transform translate-x-32 -translate-y-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-purple-100 rounded-full opacity-20 transform -translate-x-24 translate-y-24"></div>
            
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="inline-block bg-blue-100 text-blue-600 px-6 py-3 rounded-full text-sm font-semibold mb-6 shadow-sm">
                        ✨ Keunggulan Program
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Mengapa Memilih <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">PLN NP?</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                        Program magang kami dirancang untuk memberikan pengalaman langsung di industri energi dengan mentoring dari para ahli
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Benefit 1 -->
                    <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 border border-white/50" data-aos="fade-up" data-aos-delay="100">
                        <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 w-20 h-20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-yellow-600 transition-colors">Pembelajaran Sistem Energi</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Memahami seluk-beluk sistem pembangkit listrik dan teknologi terkini di bidang energi modern dengan pendampingan langsung dari expert
                        </p>
                        <div class="flex items-center text-yellow-600 font-semibold group-hover:text-yellow-700 cursor-pointer">
                            <span>Pelajari lebih lanjut</span>
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Benefit 2 -->
                    <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 border border-white/50" data-aos="fade-up" data-aos-delay="200">
                        <div class="bg-gradient-to-br from-green-400 to-green-500 w-20 h-20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-green-600 transition-colors">Sertifikat & Referensi</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Mendapatkan sertifikat resmi yang diakui industri dan rekomendasi untuk pengembangan karir masa depan di bidang energi
                        </p>
                        <div class="flex items-center text-green-600 font-semibold group-hover:text-green-700 cursor-pointer">
                            <span>Pelajari lebih lanjut</span>
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Benefit 3 -->
                    <div class="group bg-white/80 backdrop-blur-sm rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-4 border border-white/50" data-aos="fade-up" data-aos-delay="300">
                        <div class="bg-gradient-to-br from-blue-400 to-blue-500 w-20 h-20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 group-hover:text-blue-600 transition-colors">Networking Profesional</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Membangun jaringan profesional dengan para ahli di bidang kelistrikan dan energi serta alumni yang sukses di industri
                        </p>
                        <div class="flex items-center text-blue-600 font-semibold group-hover:text-blue-700 cursor-pointer">
                            <span>Pelajari lebih lanjut</span>
                            <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section class="py-20 bg-white relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" style="background-image: radial-gradient(circle at 1px 1px, rgba(59, 130, 246, 0.5) 1px, transparent 0); background-size: 20px 20px;"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="text-center mb-16" data-aos="fade-up">
                    <span class="inline-block bg-yellow-100 text-yellow-600 px-6 py-3 rounded-full text-sm font-semibold mb-6 shadow-sm">
                        📋 Proses Mudah
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                        Cara <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 to-orange-500">Mendaftar</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                        Hanya 4 langkah sederhana untuk memulai karir Anda di industri energi
                    </p>
                </div>

                <div class="grid md:grid-cols-4 gap-8 relative">
                    <!-- Connection Lines -->
                    <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-blue-200 via-green-200 via-yellow-200 to-purple-200 transform -translate-y-1/2 z-0"></div>
                    
                    <!-- Step 1 -->
                    <div class="text-center group relative z-10" data-aos="fade-up" data-aos-delay="100">
                        <div class="relative mb-6">
                            <div class="bg-gradient-to-br from-blue-400 to-blue-500 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <span class="text-3xl font-bold text-white">1</span>
                            </div>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition-colors">Data Pribadi</h3>
                        <p class="text-gray-600">Lengkapi informasi pribadi dan kontak Anda</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="text-center group relative z-10" data-aos="fade-up" data-aos-delay="200">
                        <div class="relative mb-6">
                            <div class="bg-gradient-to-br from-green-500 to-green-600 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <span class="text-3xl font-bold text-white">2</span>
                            </div>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-green-600 transition-colors">Data Institusi</h3>
                        <p class="text-gray-600">Masukkan data universitas dan jurusan</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="text-center group relative z-10" data-aos="fade-up" data-aos-delay="300">
                        <div class="relative mb-6">
                            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <span class="text-3xl font-bold text-white">3</span>
                            </div>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-yellow-600 transition-colors">Periode Magang</h3>
                        <p class="text-gray-600">Pilih periode dan bidang magang</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="text-center group relative z-10" data-aos="fade-up" data-aos-delay="400">
                        <div class="relative mb-6">
                            <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-24 h-24 rounded-3xl flex items-center justify-center mx-auto shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                                <span class="text-3xl font-bold text-white">4</span>
                            </div>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                                <svg class="w-4 h-4 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-purple-600 transition-colors">Upload Dokumen</h3>
                        <p class="text-gray-600">Lengkapi semua berkas persyaratan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 relative overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")]"></div>
            <div class="absolute top-0 left-0 w-32 h-32 bg-white/5 rounded-full animate-float" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-0 right-0 w-24 h-24 bg-white/5 rounded-full animate-float" style="animation-delay: 3s;"></div>
            
            <div class="max-w-4xl mx-auto text-center px-6 relative z-10" data-aos="fade-up">
                <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-12 border border-white/20 shadow-2xl">
                    <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">
                        Siap Memulai <span class="text-yellow-400">Perjalanan Karir</span> Anda?
                    </h2>
                    <p class="text-xl text-blue-50 mb-8 max-w-2xl mx-auto leading-relaxed">
                        Bergabunglah dengan ribuan alumni yang telah sukses membangun karir di industri energi
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @guest
                            <a href="{{ route('login') }}" class="group bg-yellow-400 text-blue-800 px-10 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105">
                                <span class="flex items-center justify-center">
                                    Daftar Sekarang
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </a>
                        @else
                            <a href="{{ route('pendaftaran.create') }}" class="group bg-yellow-400 text-blue-800 px-10 py-4 rounded-full font-bold text-lg hover:bg-yellow-300 transition-all shadow-xl hover:shadow-2xl transform hover:scale-105">
                                <span class="flex items-center justify-center">
                                    Mulai Pendaftaran
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                            </a>
                        @endguest
                        <a href="#kontak" class="group bg-white/10 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all backdrop-blur-sm border border-white/30 transform hover:scale-105">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer id="kontak" class="bg-gradient-to-r from-blue-800 via-blue-900 to-blue-800 text-white py-12 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 via-blue-400 to-purple-400"></div>
            
            <div class="max-w-6xl mx-auto px-4 relative z-10">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div class="col-span-2" data-aos="fade-up">
                        <!-- Logo Section -->
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="relative">
                                <img src="{{ asset('images/pln_logo.png') }}" 
                                     alt="PLN Logo" 
                                     class="w-16 h-16 object-contain drop-shadow-lg relative z-10 transition-transform hover:scale-110">
                                <div class="absolute inset-0 bg-yellow-400/30 rounded-full blur-lg scale-110"></div>
                            </div>
                            <div>
                                <div class="font-bold text-xl text-white">PT PLN Nusantara Power</div>
                                <div class="text-blue-200 text-sm">Unit Pembangkitan Muara Tawar</div>
                            </div>
                        </div>
                        <p class="text-blue-200 text-sm leading-relaxed max-w-md mb-6">
                            Anak perusahaan PT PLN (Persero) yang bergerak dalam bidang pembangkitan listrik untuk kemajuan Indonesia.
                        </p>
                        
                        <!-- Social Media Icons -->
                        <div class="flex space-x-3">
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all duration-300 group hover:scale-110 transform">
                                <svg class="w-5 h-5 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.004C6.478 2.004 2 6.482 2 12.004c0 5.522 4.478 10 10 10 5.522 0 10-4.478 10-10 0-5.522-4.478-10-10-10zm-.001 18.18c-4.508 0-8.182-3.674-8.182-8.176 0-4.502 3.674-8.176 8.182-8.176 4.502 0 8.176 3.674 8.176 8.176 0 4.502-3.674 8.176-8.176 8.176zm-.001-14.32a6.003 6.003 0 00-4.243 10.243 1 1 0 001.415-1.415A3.978 3.978 0 0112 9.004c2.209 0 4 1.791 4 4 0 1.657-1.343 3-3 3a1 1 0 100 2c2.209 0 4-1.791 4-4 0-3.313-2.687-6-6-6zm-1 9.004a1 1 0 011-1h3a1 1 0 110 2h-3a1 1 0 01-1-1z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all duration-300 group hover:scale-110 transform">
                                <svg class="w-5 h-5 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.004C6.478 2.004 2 6.482 2 12.004c0 5.522 4.478 10 10 10 5.522 0 10-4.478 10-10 0-5.522-4.478-10-10-10zm-.001 18.18c-4.508 0-8.182-3.674-8.182-8.176 0-4.502 3.674-8.176 8.182-8.176 4.502 0 8.176 3.674 8.176 8.176 0 4.502-3.674 8.176-8.176 8.176zm-.001-14.32a6.003 6.003 0 00-4.243 10.243 1 1 0 001.415-1.415A3.978 3.978 0 0112 9.004c2.209 0 4 1.791 4 4 0 1.657-1.343 3-3 3a1 1 0 100 2c2.209 0 4-1.791 4-4 0-3.313-2.687-6-6-6zm-1 9.004a1 1 0 011-1h3a1 1 0 110 2h-3a1 1 0 01-1-1z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center hover:bg-blue-500 transition-all duration-300 group hover:scale-110 transform">
                                <svg class="w-5 h-5 text-white group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.004C6.478 2.004 2 6.482 2 12.004c0 5.522 4.478 10 10 10 5.522 0 10-4.478 10-10 0-5.522-4.478-10-10-10zm-.001 18.18c-4.508 0-8.182-3.674-8.182-8.176 0-4.502 3.674-8.176 8.182-8.176 4.502 0 8.176 3.674 8.176 8.176 0 4.502-3.674 8.176-8.176 8.176zm-.001-14.32a6.003 6.003 0 00-4.243 10.243 1 1 0 001.415-1.415A3.978 3.978 0 0112 9.004c2.209 0 4 1.791 4 4 0 1.657-1.343 3-3 3a1 1 0 100 2c2.209 0 4-1.791 4-4 0-3.313-2.687-6-6-6zm-1 9.004a1 1 0 011-1h3a1 1 0 110 2h-3a1 1 0 01-1-1z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="font-bold text-lg mb-4 text-yellow-400">Quick Links</h3>
                    <ul class="space-y-3 text-blue-200">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-all hover:pl-2 duration-200 flex items-center text-sm group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Dashboard
                        </a></li>
                        <li><a href="{{ route('pendaftaran.create') }}" class="hover:text-white transition-all hover:pl-2 duration-200 flex items-center text-sm group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Pendaftaran
                        </a></li>
                        <li><a href="{{ route('hasil') }}" class="hover:text-white transition-all hover:pl-2 duration-200 flex items-center text-sm group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            Hasil
                        </a></li>
                        @auth
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-all hover:pl-2 duration-200 flex items-center text-sm group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            About
                        </a></li>
                        @endauth
                    </ul>
                </div>

                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="font-bold text-lg mb-4 text-yellow-400">Kontak Kami</h3>
                    <div class="space-y-3 text-blue-200">
                        <div class="flex items-center space-x-3 group">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                                </svg>
                            </div>
                            <span class="text-sm">(021) 88990609</span>
                        </div>
                        <div class="flex items-center space-x-3 group">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                </svg>
                            </div>
                            <span class="text-sm">62-21-88990055</span>
                        </div>
                        <div class="flex items-center space-x-3 group">
                            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.559-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span class="text-sm">www.plnnusantarapower.co.id</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-blue-600/50 pt-6 text-center">
                <p class="text-blue-200 text-sm">
                    &copy; 2025 PT PLN Nusantara Power UP Muara Tawar. Semua hak cipta dilindungi undang-undang.
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts dan Styles di dalam div root -->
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
            // Initialize AOS
            AOS.init({
                duration: 500,
                easing: 'ease-out',
                once: true,
                offset: 100
            });
        };
        document.head.appendChild(aosJS);

        // Counter Animation
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        const animateCounters = () => {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const inc = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + inc);
                    setTimeout(animateCounters, 10);
                } else {
                    counter.innerText = target;
                }
            });
        };

        // Trigger counter animation when stats section is visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.py-20.bg-white');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
    </script>

    <style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    @keyframes fade-in-up {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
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

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    .animate-fade-in-up {
        animation: fade-in-up 1s ease-out forwards;
        opacity: 0;
    }

    .animate-fade-in {
        animation: fade-in 1s ease-out forwards;
    }

    .animate-fade-in-delay {
        animation: fade-in-delay 1s ease-out forwards;
    }

    .animate-fade-in-slow {
        animation: fade-in-slow 1.5s ease-out forwards;
    }

    /* Counter Animation */
    .counter {
        transition: all 0.3s ease;
    }
    </style>
</div>





