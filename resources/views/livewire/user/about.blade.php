<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-yellow-50 font-sans antialiased">
    
    <!-- Full Page Hero Carousel Section -->
    <section class="relative h-screen overflow-hidden">
        <div x-data="{ 
            activeSlide: 0, 
            loading: true,
            slides: [
                {
                    image: '{{ asset('images/background_pln.png') }}',
                    title: 'Mengenal Lebih Dekat',
                    subtitle: 'PLN Nusantara Power UP Muara Tawar',
                    description: 'Sebagai salah satu unit pembangkit listrik terbesar di Indonesia, kami berkomitmen untuk menerangi negeri dengan energi yang andal dan berkelanjutan.'
                },
                {
                    image: '{{ asset('images/pln.jpg') }}',
                    title: 'Teknologi Modern',
                    subtitle: 'Inovasi Energi untuk Masa Depan',
                    description: 'Dengan kapasitas 920 MW, kami menggunakan teknologi terkini untuk menghasilkan listrik yang efisien dan ramah lingkungan bagi masyarakat Indonesia.'
                },
                {
                    image: '{{ asset('images/pln2.jpg') }}',
                    title: 'Berkomitmen pada Keunggulan',
                    subtitle: 'Melayani dengan Dedikasi Tinggi',
                    description: 'Tim profesional kami bekerja 24/7 untuk memastikan pasokan listrik yang stabil dan berkualitas tinggi untuk sistem kelistrikan Jawa-Bali.'
                }
            ],
            autoplay: true,
            init() {
                // Initial loading animation
                setTimeout(() => {
                    this.loading = false;
                }, 1500);

                if (this.autoplay) {
                    setInterval(() => {
                        this.activeSlide = (this.activeSlide === this.slides.length - 1) ? 0 : this.activeSlide + 1;
                    }, 5000);
                }
            }
        }" class="relative h-full">

            <!-- Loading Screen -->
            <div x-show="loading" 
                 x-transition:leave="transition-all ease-in-out duration-1000"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-black z-50 flex items-center justify-center">
                <div class="text-center text-white">
                    <div class="animate-spin rounded-full h-20 w-20 border-t-4 border-yellow-400 mx-auto mb-6"></div>
                    <div class="flex items-center justify-center mb-4">
                        <img src="{{ asset('images/pln_logo.png') }}" alt="PLN Logo" class="w-16 h-16 mr-4 animate-pulse">
                        <div>
                            <div class="text-2xl font-bold animate-fade-in">PLN Nusantara Power</div>
                            <div class="text-sm text-yellow-300 animate-fade-in-delay">Unit Pembangkitan Muara Tawar</div>
                        </div>
                    </div>
                    <div class="text-sm opacity-70 animate-fade-in-slow">Memuat halaman tentang...</div>
                </div>
            </div>
            
            <!-- Slides -->
            <div class="relative h-full">
                <template x-for="(slide, index) in slides" :key="index">
                    <div x-show="activeSlide === index && !loading"
                         x-transition:enter="transition ease-in-out duration-1500"
                         x-transition:enter-start="opacity-0 transform scale-110"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in-out duration-1000"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute inset-0 w-full h-full">
                        
                        <!-- Background Image with Animation -->
                        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat transform scale-105 animate-ken-burns"
                             :style="`background-image: url('${slide.image}')`">
                        </div>
                        
                        <!-- Enhanced Dark Overlay Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-br from-black/40 via-black/60 to-black/100"></div>
                        
                        <!-- Additional depth overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>
                        
                        <!-- Content Container -->
                        <div class="absolute inset-0 flex items-center justify-center z-10">
                            <div class="max-w-6xl mx-auto px-6 text-center text-white">
                                <!-- Logo PLN -->
                                <div class="flex justify-center mb-8"
                                     x-show="activeSlide === index && !loading"
                                     x-transition:enter="transition ease-out duration-1200 delay-300"
                                     x-transition:enter-start="opacity-0 transform translateY(-50px) scale-50"
                                     x-transition:enter-end="opacity-100 transform translateY(0) scale-100">
                                    <div class="relative">
                                        <img src="{{ asset('images/pln_logo.png') }}" 
                                             alt="PLN Logo" 
                                             class="w-20 h-20 object-contain drop-shadow-2xl animate-float-gentle">
                                        <div class="absolute inset-0 bg-yellow-400/20 rounded-full blur-xl scale-150 animate-pulse-slow"></div>
                                    </div>
                                </div>
                                
                                <!-- Main Title -->
                                <h1 x-text="slide.title" 
                                    x-show="activeSlide === index && !loading"
                                    x-transition:enter="transition ease-out duration-1200 delay-600"
                                    x-transition:enter-start="opacity-0 transform translateY(60px)"
                                    x-transition:enter-end="opacity-100 transform translateY(0)"
                                    class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-4 text-white drop-shadow-2xl animate-text-reveal">
                                </h1>
                                
                                <!-- Subtitle -->
                                <h2 x-text="slide.subtitle"
                                    x-show="activeSlide === index && !loading" 
                                    x-transition:enter="transition ease-out duration-1200 delay-900"
                                    x-transition:enter-start="opacity-0 transform translateY(60px)"
                                    x-transition:enter-end="opacity-100 transform translateY(0)"
                                    class="text-xl md:text-2xl lg:text-4xl font-bold mb-8 text-yellow-400 drop-shadow-lg animate-glow">
                                </h2>
                                
                                <!-- Description -->
                                <p x-text="slide.description"
                                   x-show="activeSlide === index && !loading"
                                   x-transition:enter="transition ease-out duration-1200 delay-1200"
                                   x-transition:enter-start="opacity-0 transform translateY(60px)"
                                   x-transition:enter-end="opacity-100 transform translateY(0)"
                                   class="text-lg md:text-xl font-light text-white/95 max-w-4xl mx-auto leading-relaxed mb-10 drop-shadow-md animate-fade-in-up">
                                </p>
                                
                                <!-- CTA Button -->
                                <div x-show="activeSlide === index && !loading"
                                     x-transition:enter="transition ease-out duration-1200 delay-1500"
                                     x-transition:enter-start="opacity-0 transform translateY(60px) scale-75"
                                     x-transition:enter-end="opacity-100 transform translateY(0) scale-100">
                                    <a href="#company-overview" 
                                       class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 font-bold rounded-full text-lg shadow-2xl hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 transform hover:scale-105 hover:-translate-y-2 group animate-bounce-subtle">
                                        Pelajari Selengkapnya
                                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L14.586 10l-4.293-4.293a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Animated Particles -->
                        <div class="absolute inset-0 overflow-hidden pointer-events-none">
                            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white/20 rounded-full animate-float-1"></div>
                            <div class="absolute top-1/3 right-1/3 w-1 h-1 bg-yellow-400/40 rounded-full animate-float-2"></div>
                            <div class="absolute bottom-1/3 left-1/5 w-1.5 h-1.5 bg-white/15 rounded-full animate-float-3"></div>
                            <div class="absolute top-1/2 right-1/4 w-1 h-1 bg-white/25 rounded-full animate-float-4"></div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Navigation Arrows -->
            <button @click="activeSlide = (activeSlide === 0) ? slides.length - 1 : activeSlide - 1" 
                    x-show="!loading"
                    x-transition:enter="transition ease-out duration-800 delay-2000"
                    x-transition:enter-start="opacity-0 transform translateX(-30px)"
                    x-transition:enter-end="opacity-100 transform translateX(0)"
                    class="absolute top-1/2 left-8 transform -translate-y-1/2 w-12 h-12 bg-white/15 backdrop-blur-sm text-white rounded-full hover:bg-white/25 transition-all duration-300 z-20 group border border-white/20 hover:scale-110">
                <svg class="w-6 h-6 mx-auto group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            
            <button @click="activeSlide = (activeSlide === slides.length - 1) ? 0 : activeSlide + 1" 
                    x-show="!loading"
                    x-transition:enter="transition ease-out duration-800 delay-2000"
                    x-transition:enter-start="opacity-0 transform translateX(30px)"
                    x-transition:enter-end="opacity-100 transform translateX(0)"
                    class="absolute top-1/2 right-8 transform -translate-y-1/2 w-12 h-12 bg-white/15 backdrop-blur-sm text-white rounded-full hover:bg-white/25 transition-all duration-300 z-20 group border border-white/20 hover:scale-110">
                <svg class="w-6 h-6 mx-auto group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Slide Indicators -->
            <div x-show="!loading"
                 x-transition:enter="transition ease-out duration-800 delay-1800"
                 x-transition:enter-start="opacity-0 transform translateY(30px)"
                 x-transition:enter-end="opacity-100 transform translateY(0)"
                 class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-20">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index" 
                            :class="{'bg-yellow-400 w-10 shadow-lg': activeSlide === index, 'bg-white/50 w-3': activeSlide !== index}" 
                            class="h-3 rounded-full transition-all duration-300 hover:bg-white/70 border border-white/30 hover:scale-110">
                    </button>
                </template>
            </div>

            <!-- Scroll Indicator -->
            <div x-show="!loading"
                 x-transition:enter="transition ease-out duration-800 delay-2200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="absolute bottom-16 left-1/2 transform -translate-x-1/2 text-white/80 animate-bounce z-20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </section>

    <!-- Company Overview Section -->
    <section id="company-overview" class="py-16 relative bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Tentang Perusahaan</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-yellow-400 mx-auto mb-4"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Mengenal lebih dalam profil PLN Nusantara Power Unit Pembangkitan Muara Tawar
                </p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <!-- Content Cards -->
                <div class="space-y-6" data-aos="fade-right">
                    <!-- Main Info Card -->
                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-2xl shadow-lg border border-blue-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-blue-800 mb-3">Pembangkit Listrik Tenaga Gas Uap</h3>
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    PLTGU dengan kapasitas terpasang <span class="font-bold text-blue-600">920 MW</span> 
                                    yang berlokasi di Bekasi, Jawa Barat. Menyediakan pasokan listrik andal untuk sistem kelistrikan Jawa-Bali.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Technology Card -->
                    <div class="bg-gradient-to-br from-yellow-50 to-white p-6 rounded-2xl shadow-lg border border-yellow-100 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-blue-800 mb-3">Teknologi Terdepan</h3>
                                <p class="text-gray-700 text-sm leading-relaxed">
                                    Menggunakan teknologi Combined Cycle Gas Turbine (CCGT) untuk efisiensi tinggi 
                                    dan ramah lingkungan dalam mendukung transisi energi berkelanjutan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Image & Stats -->
                <div class="relative" data-aos="fade-left">
                    <div class="relative overflow-hidden rounded-2xl shadow-xl">
                        <img src="{{ asset('images/background_pln.png') }}" 
                             alt="PLN Muara Tawar" 
                             class="w-full h-80 object-cover transform hover:scale-105 transition-all duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h4 class="text-lg font-bold">PLN Nusantara Power</h4>
                            <p class="text-blue-200 text-sm">Unit Pembangkitan Muara Tawar</p>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 gap-3 mt-4">
                        <div class="bg-gradient-to-br from-blue-600 to-blue-700 p-4 rounded-xl text-white text-center">
                            <div class="text-2xl font-bold counter" data-target="920">0</div>
                            <div class="text-xs text-blue-200">MW Kapasitas</div>
                        </div>
                        <div class="bg-gradient-to-br from-green-600 to-green-700 p-4 rounded-xl text-white text-center">
                            <div class="text-2xl font-bold counter" data-target="15">0</div>
                            <div class="text-xs text-green-200">Tahun Beroperasi</div>
                        </div>
                        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 p-4 rounded-xl text-white text-center">
                            <div class="text-2xl font-bold counter" data-target="300">0</div>
                            <div class="text-xs text-yellow-200">Karyawan</div>
                        </div>
                        <div class="bg-gradient-to-br from-purple-600 to-purple-700 p-4 rounded-xl text-white text-center">
                            <div class="text-2xl font-bold counter" data-target="99">0</div>
                            <div class="text-xs text-purple-200">% Reliability</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="py-16 bg-gradient-to-br from-blue-50 to-white relative overflow-hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Visi & Misi</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-yellow-400 mx-auto mb-4"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Komitmen kami dalam membangun masa depan energi Indonesia yang berkelanjutan
                </p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Visi -->
                <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 p-8 rounded-2xl shadow-xl text-white hover:scale-105 transition-all duration-300" data-aos="fade-right">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </div>
                        <h3 class="text-2xl font-bold">Visi</h3>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-5 rounded-xl">
                        <p class="leading-relaxed">
                            "Menjadi Perusahaan Pembangkitan yang Terdepan dan Terpercaya untuk Energi Berkelanjutan di Indonesia dan Pasar Global"
                        </p>
                    </div>
                </div>

                <!-- Misi -->
                <div class="bg-gradient-to-br from-green-500 to-green-600 p-8 rounded-2xl shadow-xl text-white hover:scale-105 transition-all duration-300" data-aos="fade-left">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                        </div>
                        <h3 class="text-2xl font-bold">Misi</h3>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-5 rounded-xl">
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 bg-white rounded-full mt-2 mr-2 flex-shrink-0"></span>
                                Mengelola energi pembangkit untuk jangka panjang dengan daya saing tinggi
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 bg-white rounded-full mt-2 mr-2 flex-shrink-0"></span>
                                Memberikan energi ramah lingkungan berkualitas
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 bg-white rounded-full mt-2 mr-2 flex-shrink-0"></span>
                                Mendukung pertumbuhan berkelanjutan
                            </li>
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 bg-white rounded-full mt-2 mr-2 flex-shrink-0"></span>
                                Mengoptimalkan portofolio bisnis untuk emisi karbon rendah
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AKHLAK Values Section -->
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    Budaya Perusahaan - <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">AKHLAK</span>
                </h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-yellow-400 mx-auto mb-4"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Nilai-nilai inti yang menjadi pedoman dalam setiap aktivitas perusahaan
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Amanah -->
                <div class="group bg-gradient-to-br from-yellow-400 to-yellow-500 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </div>
                        <h3 class="text-lg font-bold text-white">Amanah</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Menjalankan tugas dengan penuh tanggung jawab, memenuhi janji dan komitmen, serta berpegang teguh pada nilai-nilai kebenaran.
                    </p>
                </div>

                <!-- Kompeten -->
                <div class="group bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Kompeten</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Terus belajar dan mengembangkan kapabilitas diri, meningkatkan kompetensi tim, serta menguasai keterampilan teknis dan kepemimpinan.
                    </p>
                </div>

                <!-- Harmonis -->
                <div class="group bg-gradient-to-br from-green-500 to-green-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                                <path d="M6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Harmonis</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Saling peduli dan menghargai perbedaan, membangun lingkungan kerja yang kondusif, serta suka menolong sesama.
                    </p>
                </div>

                <!-- Loyal -->
                <div class="group bg-gradient-to-br from-purple-500 to-purple-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                        </div>
                        <h3 class="text-lg font-bold text-white">Loyal</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Berdedikasi mengutamakan kepentingan bangsa, berkomitmen memberikan yang terbaik, dan menjaga nama baik perusahaan.
                    </p>
                </div>

                <!-- Adaptif -->
                <div class="group bg-gradient-to-br from-indigo-500 to-indigo-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="500">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Adaptif</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Terus berinovasi dan antusias, cepat menyesuaikan diri dengan perubahan, serta melakukan perbaikan berkelanjutan.
                    </p>
                </div>

                <!-- Kolaboratif -->
                <div class="group bg-gradient-to-br from-pink-500 to-pink-600 p-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="600">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-white">Kolaboratif</h3>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Membangun kerja sama sinergis, memberi kesempatan berbagai pihak berkontribusi, dan menggerakkan sumber daya untuk tujuan bersama.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="py-16 bg-gradient-to-br from-blue-50 to-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Lokasi Kami</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-yellow-400 mx-auto mb-4"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Berlokasi strategis di Bekasi untuk melayani sistem kelistrikan Jawa-Bali
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <!-- Location Info -->
                <div class="space-y-4" data-aos="fade-right">
                    <div class="bg-white p-6 rounded-2xl shadow-lg">
                        <div class="flex items-start space-x-4 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-blue-800 mb-2">Alamat Lengkap</h3>
                                <p class="text-gray-700 text-sm">
                                    Jl. Raya Muara Tawar KM 19<br>
                                    Muara Tawar, Tarumajaya<br>
                                    Kabupaten Bekasi, Jawa Barat 17211
                                </p>
                            </div>
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-3">
                            <div class="bg-blue-50 p-3 rounded-lg text-center">
                                <div class="text-sm font-semibold text-blue-800">Koordinat GPS</div>
                                <div class="text-xs text-gray-600">-6.184721, 107.168877</div>
                            </div>
                            <div class="bg-yellow-50 p-3 rounded-lg text-center">
                                <div class="text-sm font-semibold text-yellow-700">Kode Pos</div>
                                <div class="text-xs text-gray-600">17211</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map -->
                <div class="relative" data-aos="fade-left">
                    <div class="bg-white p-4 rounded-2xl shadow-lg">
                        <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.3042422311123!2d106.9943771109083!3d-6.089653593871161!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a21283cb924ff%3A0x42a4e4f8efb8f58c!2sPT%20PLN%20Nusantara%20Power%20UP%20Muara%20Tawar!5e0!3m2!1sid!2sid!4v1754456599624!5m2!1sid!2sid"
                                width="100%" 
                                height="300" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">Hubungi Kami</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-yellow-400 mx-auto mb-4"></div>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Tim kami siap membantu menjawab pertanyaan Anda
                </p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Phone -->
                <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-2xl shadow-lg text-center hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-2">Telepon</h3>
                    <p class="text-gray-600 font-semibold">(021) 88990609</p>
                    <p class="text-gray-500 text-sm mt-1">Senin - Jumat, 08:00 - 16:00</p>
                </div>

                <!-- Fax -->
                <div class="bg-gradient-to-br from-blue-50 to-white p-6 rounded-2xl shadow-lg text-center hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm1 2a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-2">Fax</h3>
                    <p class="text-gray-600 font-semibold">62-21-88990055</p>
                    <p class="text-gray-500 text-sm mt-1">Untuk dokumen resmi</p>
                </div>

                <!-- Website -->
                <div class="bg-gradient-to-br from-purple-50 to-white p-6 rounded-2xl shadow-lg text-center hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zm9.133 0h1.946a6.004 6.004 0 00-2.783-4.118C12.733 6.03 13.027 7.454 13.116 9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-blue-800 mb-2">Website</h3>
                    <p class="text-gray-600 font-semibold">plnnusantarapower.co.id</p>
                    <p class="text-gray-500 text-sm mt-1">Informasi lengkap</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 relative overflow-hidden">
        <div class="relative bg-gradient-to-r from-blue-800 to-blue-900 rounded-2xl mx-4 sm:mx-6 lg:mx-8 p-8 text-white text-center shadow-xl">
            <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/10 to-transparent rounded-2xl"></div>
            
            <div class="relative z-10" data-aos="fade-up">
                <h2 class="text-2xl md:text-3xl font-bold mb-4">Bergabunglah dengan Kami</h2>
                <p class="text-lg mb-6 opacity-90 max-w-2xl mx-auto">
                    Jadilah bagian dari masa depan energi Indonesia bersama PLN Nusantara Power UP Muara Tawar
                </p>
                <a href="{{ route('pendaftaran.create') }}" 
                   class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 font-bold rounded-xl text-lg shadow-lg hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 transform hover:scale-105">
                    Daftar Magang Sekarang
                    <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 15.707a1 1 0 010-1.414L14.586 10l-4.293-4.293a1 1 0 111.414-1.414l5 5a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-blue-800 via-blue-900 to-blue-800 text-white py-12">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-2">
                    <div class="flex items-center space-x-4 mb-4">
                        <img src="{{ asset('images/pln_logo.png') }}" alt="PLN Logo" class="w-12 h-12">
                        <div>
                            <div class="font-bold text-lg">PT PLN Nusantara Power</div>
                            <div class="text-blue-200 text-sm">Unit Pembangkitan Muara Tawar</div>
                        </div>
                    </div>
                    <p class="text-blue-200 text-sm leading-relaxed max-w-md">
                        Anak perusahaan PT PLN (Persero) yang bergerak dalam bidang pembangkitan listrik untuk kemajuan Indonesia.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 text-yellow-400">Quick Links</h3>
                    <ul class="space-y-2 text-blue-200 text-sm">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                        <li><a href="{{ route('pendaftaran.create') }}" class="hover:text-white transition-colors">Pendaftaran</a></li>
                        <li><a href="{{ route('hasil') }}" class="hover:text-white transition-colors">Hasil</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4 text-yellow-400">Kontak</h3>
                    <div class="space-y-2 text-blue-200 text-sm">
                        <div>(021) 88990609</div>
                        <div>62-21-88990055</div>
                        <div>plnnusantarapower.co.id</div>
                    </div>
                </div>
            </div>

            <div class="border-t border-blue-600/50 pt-6 text-center">
                <p class="text-blue-200 text-sm">
                    &copy; 2025 PT PLN Nusantara Power UP Muara Tawar. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <div class="fixed bottom-8 right-8 z-50" style="opacity: 0; visibility: hidden; transition: all 0.3s;">
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-yellow-500 text-blue-900 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-110 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
        </button>
    </div>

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
                duration: 800,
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

        const statsSection = document.querySelector('.py-16.relative.bg-white');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Back to top button visibility
        const backToTopBtn = document.querySelector('.fixed.bottom-8.right-8');
        if (backToTopBtn) {
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 300) {
                    backToTopBtn.style.opacity = '1';
                    backToTopBtn.style.visibility = 'visible';
                } else {
                    backToTopBtn.style.opacity = '0';
                    backToTopBtn.style.visibility = 'hidden';
                }
            });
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
    /* Enhanced Animations */
    @keyframes ken-burns {
        0% { transform: scale(1) rotate(0deg); }
        50% { transform: scale(1.1) rotate(0.5deg); }
        100% { transform: scale(1.05) rotate(0deg); }
    }

    @keyframes float-gentle {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }

    @keyframes pulse-slow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.05); }
    }

    @keyframes text-reveal {
        0% { opacity: 0; transform: translateY(30px) scale(0.95); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes glow {
        0%, 100% { text-shadow: 0 0 20px rgba(251, 191, 36, 0.5); }
        50% { text-shadow: 0 0 30px rgba(251, 191, 36, 0.8); }
    }

    @keyframes bounce-subtle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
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

    @keyframes float-1 {
        0%, 100% { transform: translate(0, 0); opacity: 0.7; }
        33% { transform: translate(30px, -30px); opacity: 1; }
        66% { transform: translate(-20px, 20px); opacity: 0.4; }
    }

    @keyframes float-2 {
        0%, 100% { transform: translate(0, 0); opacity: 0.5; }
        25% { transform: translate(-40px, -20px); opacity: 0.8; }
        50% { transform: translate(20px, 40px); opacity: 0.3; }
        75% { transform: translate(-10px, -10px); opacity: 0.9; }
    }

    @keyframes float-3 {
        0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.6; }
        50% { transform: translate(50px, -50px) scale(1.2); opacity: 1; }
    }

    @keyframes float-4 {
        0%, 100% { transform: translate(0, 0); opacity: 0.4; }
        33% { transform: translate(-30px, 40px); opacity: 0.8; }
        66% { transform: translate(40px, -20px); opacity: 0.2; }
    }

    /* Apply animations */
    .animate-ken-burns { animation: ken-burns 20s ease-in-out infinite; }
    .animate-float-gentle { animation: float-gentle 4s ease-in-out infinite; }
    .animate-pulse-slow { animation: pulse-slow 3s ease-in-out infinite; }
    .animate-text-reveal { animation: text-reveal 1s ease-out forwards; }
    .animate-glow { animation: glow 2s ease-in-out infinite; }
    .animate-bounce-subtle { animation: bounce-subtle 2s ease-in-out infinite; }
    .animate-fade-in { animation: fade-in 1s ease-out forwards; }
    .animate-fade-in-delay { animation: fade-in-delay 2s ease-out forwards; }
    .animate-fade-in-slow { animation: fade-in-slow 3s ease-out forwards; }
    .animate-float-1 { animation: float-1 8s ease-in-out infinite; }
    .animate-float-2 { animation: float-2 10s ease-in-out infinite; }
    .animate-float-3 { animation: float-3 7s ease-in-out infinite; }
    .animate-float-4 { animation: float-4 9s ease-in-out infinite; }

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

    .animate-fade-in-up {
        animation: fade-in-up 1s ease-out forwards;
        opacity: 0;
    }

    /* Counter Animation */
    .counter {
        transition: all 0.3s ease;
    }

    html { scroll-behavior: smooth; }
    
    .backdrop-blur-sm {
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { 
        background: linear-gradient(135deg, #3b82f6, #1d4ed8); 
        border-radius: 10px; 
    }

    /* Enhanced drop shadows */
    .drop-shadow-2xl {
        filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
    }
    </style>
</div>