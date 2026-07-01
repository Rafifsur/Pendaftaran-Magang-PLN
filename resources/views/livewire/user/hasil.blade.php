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

    <!-- Loading Overlay -->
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
                        <div class="text-sm text-yellow-300 animate-fade-in-delay">Status Permohonan Magang</div>
                    </div>
                </div>
                <div class="text-sm opacity-70 animate-fade-in-slow">Memuat status permohonan...</div>
            </div>
        </div>

        <!-- Main Content -->
        <div x-show="!loading" 
             x-transition:enter="transition ease-out duration-1000 delay-200"
             x-transition:enter-start="opacity-0 transform translateY(20px)"
             x-transition:enter-end="opacity-100 transform translateY(0)"
             class="flex-1 py-12 relative z-10">
            
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Enhanced Header -->
                <div data-aos="fade-down" 
                     data-aos-duration="800"
                     class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-3xl mb-6 shadow-2xl animate-bounce-gentle">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 bg-clip-text text-transparent mb-4 animate-text-glow">
                        Status Permohonan Magang
                    </h1>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                        Pantau perkembangan permohonan magang Anda di 
                        <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-blue-800">PT PLN Nusantara Power</span>
                    </p>
                </div>

                @if($pendaftaran)
                    <!-- Enhanced Status Card with Glassmorphism -->
                    <div data-aos="fade-up" 
                         data-aos-delay="100"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-8 mb-8 border border-blue-100/30 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <!-- Status Illustration -->
                        <div class="text-center mb-10 relative z-10">
                            @if($pendaftaran->status_permohonan == 'Diterima')
                                <!-- Accepted Illustration -->
                                <div class="w-80 h-56 mx-auto mb-6 bg-gradient-to-br from-green-50 via-green-100 to-green-200 rounded-3xl flex items-center justify-center p-6 shadow-xl relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-green-400/10 to-green-600/10 rounded-3xl"></div>
                                    <div class="text-center relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-2xl animate-bounce-gentle">
                                            <img src="{{ asset('images/diterima.png') }}" alt="Diterima" class="w-16 h-16 object-contain">
                                        </div>
                                    </div>
                                </div>
                            @elseif($pendaftaran->status_permohonan == 'Ditolak')
                                <!-- Rejected Illustration -->
                                <div class="w-80 h-56 mx-auto mb-6 bg-gradient-to-br from-red-50 via-red-100 to-red-200 rounded-3xl flex items-center justify-center p-6 shadow-xl relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-red-400/10 to-red-600/10 rounded-3xl"></div>
                                    <div class="text-center relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center shadow-2xl animate-bounce-gentle">
                                            <img src="{{ asset('images/ditolak.png') }}" alt="Ditolak" class="w-16 h-16 object-contain">
                                        </div>
                                    </div>
                                </div>
                            @elseif($pendaftaran->status_permohonan == 'Proses')
                                <!-- Processing Illustration -->
                                <div class="w-80 h-56 mx-auto mb-6 bg-gradient-to-br from-blue-50 via-blue-100 to-blue-200 rounded-3xl flex items-center justify-center p-6 shadow-xl relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-400/10 to-blue-600/10 rounded-3xl"></div>
                                    <div class="text-center relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center shadow-2xl animate-pulse">
                                            <img src="{{ asset('images/proses.png') }}" alt="Proses" class="w-16 h-16 object-contain">
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Pending Illustration (Default) -->
                                <div class="w-80 h-56 mx-auto mb-6 bg-gradient-to-br from-yellow-50 via-yellow-100 to-yellow-200 rounded-3xl flex items-center justify-center p-6 shadow-xl relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-br from-yellow-400/10 to-yellow-600/10 rounded-3xl"></div>
                                    <div class="text-center relative z-10">
                                        <div class="w-32 h-32 mx-auto mb-6 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-full flex items-center justify-center shadow-2xl animate-bounce-gentle">
                                            <img src="{{ asset('images/pending.png') }}" alt="Pending" class="w-16 h-16 object-contain">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Enhanced Progress Timeline -->
                            <div class="relative mt-12">
                                <!-- Progress Line -->
                                <div class="absolute top-8 left-0 right-0 h-2 bg-gray-200 rounded-full"></div>
                                <div class="absolute top-8 left-0 h-2 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full transition-all duration-1000 shadow-lg" 
                                     style="width: @if($pendaftaran->status_permohonan == 'Pending') 33% 
                                           @elseif($pendaftaran->status_permohonan == 'Proses') 66% 
                                           @elseif($pendaftaran->status_permohonan == 'Diterima' || $pendaftaran->status_permohonan == 'Ditolak') 100% 
                                           @else 33% @endif"></div>
                                

                                <!-- Progress Steps -->
                                <div class="relative flex justify-between">
                                    <!-- Step 1: Pending -->
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-2xl
                                            @if($pendaftaran->status_permohonan == 'Pending' || $pendaftaran->status_permohonan == 'Proses' || $pendaftaran->status_permohonan == 'Diterima' || $pendaftaran->status_permohonan == 'Ditolak') 
                                                bg-gradient-to-br from-blue-600 to-blue-700 text-white border-4 border-white
                                            @else bg-gray-200 text-gray-500 @endif">
                                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="mt-4 text-sm font-bold text-gray-700 bg-white px-3 py-1 rounded-full shadow-md">Pending</span>
                                    </div>

                                    <!-- Step 2: Proses -->
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-2xl
                                            @if($pendaftaran->status_permohonan == 'Proses' || $pendaftaran->status_permohonan == 'Diterima' || $pendaftaran->status_permohonan == 'Ditolak') 
                                                bg-gradient-to-br from-blue-600 to-blue-700 text-white border-4 border-white
                                            @else bg-gray-200 text-gray-500 @endif">
                                            @if($pendaftaran->status_permohonan == 'Proses')
                                                <div class="w-8 h-8 border-3 border-white border-t-transparent rounded-full animate-spin"></div>
                                            @else
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            @endif
                                        </div>
                                        <span class="mt-4 text-sm font-bold text-gray-700 bg-white px-3 py-1 rounded-full shadow-md">Proses</span>
                                    </div>

                                    <!-- Step 3: Result -->
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full flex items-center justify-center shadow-2xl
                                            @if($pendaftaran->status_permohonan == 'Diterima') bg-gradient-to-br from-green-600 to-green-700 text-white border-4 border-white
                                            @elseif($pendaftaran->status_permohonan == 'Ditolak') bg-gradient-to-br from-red-600 to-red-700 text-white border-4 border-white
                                            @else bg-gray-200 text-gray-500 @endif">
                                            @if($pendaftaran->status_permohonan == 'Diterima')
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            @elseif($pendaftaran->status_permohonan == 'Ditolak')
                                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                            @else
                                                <span class="text-lg font-bold">3</span>
                                            @endif
                                        </div>
                                        <span class="mt-4 text-sm font-bold text-gray-700 bg-white px-3 py-1 rounded-full shadow-md">
                                            @if($pendaftaran->status_permohonan == 'Diterima') Diterima
                                            @elseif($pendaftaran->status_permohonan == 'Ditolak') Ditolak
                                            @else Hasil
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Details -->
                        <div class="text-center relative z-10">
                            @if($pendaftaran->status_permohonan == 'Diterima')
                                <h2 class="text-3xl font-bold text-green-800 mb-6">🎉 Permohonan Telah Diterima!</h2>
                                <p class="text-gray-600 mb-8 text-lg leading-relaxed max-w-2xl mx-auto">
                                    Selamat! Permohonan magang Anda telah disetujui. Untuk mendapatkan surat penerimaan magang, silakan hubungi kami melalui WhatsApp.
                                </p>

                                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                                    <a href="https://wa.me/6285211122574" target="_blank" rel="noopener noreferrer" class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl inline-flex items-center">
                                        <svg class="w-6 h-6 mr-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M20.52 3.48A11.93 11.93 0 0012 0C5.37 0 .02 5.35.02 12c0 2.11.55 4.17 1.6 6.01L0 24l6.18-1.59A11.93 11.93 0 0012 24c6.63 0 11.98-5.35 11.98-12 0-1.97-.46-3.83-1.46-5.42zM12 21.5c-1.9 0-3.76-.5-5.3-1.44l-.38-.23-3.67.94.98-3.58-.25-.39A9.5 9.5 0 012.5 12 9.5 9.5 0 0112 2.5c5.24 0 9.5 4.26 9.5 9.5S17.24 21.5 12 21.5z"/>
                                            <path d="M17.6 14.2l-1.1-.5c-.2-.1-.4-.1-.6 0l-.8.4c-.4-.2-1.1-.7-1.9-1.5-.9-.9-1.6-1.9-1.9-2.3l.4-.8c.1-.2.1-.4 0-.6l-.5-1.1c-.2-.4-.7-.6-1.1-.6H6.5c-.6 0-1.1.5-1.1 1.1 0 5.1 4.2 9.3 9.3 9.3.6 0 1.1-.5 1.1-1.1v-1.8c0-.4-.2-.9-.5-1.1z"/>
                                        </svg>
                                        Hubungi via WhatsApp
                                    </a>
                                </div>

                                <!-- Enhanced Requirements Section -->
                                <div class="text-left bg-gradient-to-br from-blue-50 to-green-50 rounded-3xl p-8 border border-blue-200">
                                    <div class="flex items-center mb-6">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-green-600 rounded-2xl flex items-center justify-center mr-4 shadow-xl">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-2xl font-bold text-gray-800">Persyaratan yang Harus Dibawa</h3>
                                    </div>
                                    
                                    @php
                                        $institusiType = '';
                                        $lowerInstitusi = strtolower($pendaftaran->institusi);
                                        if (str_contains($lowerInstitusi, 'universitas') || str_contains($lowerInstitusi, 'mahasiswa')) {
                                            $institusiType = 'universitas';
                                        } elseif (str_contains($lowerInstitusi, 'smk') || str_contains($lowerInstitusi, 'sma')) {
                                            $institusiType = 'smk_sma';
                                        }
                                    @endphp

                                    <div class="grid md:grid-cols-2 gap-8">
                                        {{-- Card untuk Mahasiswa / Universitas --}}
                                        <div class="bg-white/80 backdrop-blur-sm border-2 border-blue-200 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                                            <div class="flex items-center mb-4">
                                                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                                                    </svg>
                                                </div>
                                                <h4 class="font-bold text-blue-800 text-lg">Untuk Mahasiswa/Universitas</h4>
                                            </div>
                                            <ul class="list-none text-sm text-gray-700 space-y-3">
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Surat keterangan tanggungan kesehatan/fotocopy kartu asuransi yang masih berlaku</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>1 lembar fotocopy transkrip semester terakhir</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Surat Keterangan Catatan Kepolisian (SKCK)</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Fotocopy Kartu Tanda Mahasiswa 1 lembar</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Pasfoto berwarna ukuran 2x3 sebanyak 2 lembar</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>1 buah Materai 10.000</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Safety shoes & pakaian kerja (wearpack) untuk PKL teknis</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-blue-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Fotocopy KTP 1 lembar</span>
                                                </li>
                                            </ul>
                                        </div>

                                        {{-- Card untuk Siswa SMA/SMK --}}
                                        <div class="bg-white/80 backdrop-blur-sm border-2 border-green-200 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                                            <div class="flex items-center mb-4">
                                                <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-green-700 rounded-xl flex items-center justify-center mr-3 shadow-lg">
                                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                    </svg>
                                                </div>
                                                <h4 class="font-bold text-green-800 text-lg">Untuk Siswa SMA/SMK</h4>
                                            </div>
                                            <ul class="list-none text-sm text-gray-700 space-y-3">
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Surat keterangan tanggungan kesehatan/fotocopy kartu asuransi yang masih berlaku</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Fotocopy Rapor Semester terakhir</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Surat Keterangan Kelakuan Baik dari sekolah</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Fotocopy Kartu pelajar 1 lembar</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Pasfoto berwarna ukuran 2x3 sebanyak 2 lembar</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>1 buah Materai 10.000</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Safety shoes & pakaian kerja (wearpack) untuk PKL teknis</span>
                                                </li>
                                                <li class="flex items-start">
                                                    <span class="flex-shrink-0 w-2 h-2 bg-green-500 rounded-full mt-2 mr-3"></span>
                                                    <span>Fotocopy KTP 1 lembar</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            @elseif($pendaftaran->status_permohonan == 'Ditolak')
                                <h2 class="text-3xl font-bold text-red-800 mb-6">😔 Permohonan Telah Ditolak</h2>
                                <p class="text-gray-600 mb-8 text-lg leading-relaxed max-w-2xl mx-auto">
                                    Terima kasih atas permohonan Anda. Mohon maaf, saat ini belum dapat kami terima. Silakan ajukan kembali di kesempatan berikutnya dengan melengkapi persyaratan yang dibutuhkan.
                                </p>
                                
                                @if($pendaftaran->keterangan_admin)
                                    <div class="bg-gradient-to-br from-red-50 to-red-100 border-2 border-red-200 rounded-2xl p-6 mt-8 max-w-2xl mx-auto shadow-lg">
                                        <div class="flex items-start">
                                            <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 shadow-lg">
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-red-800 mb-2 text-lg">Alasan Penolakan:</h4>
                                                <p class="text-red-700">{{ $pendaftaran->keterangan_admin }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="mt-8">
                                    <button class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">
                                        Coba Lagi di Kesempatan Berikutnya
                                    </button>
                                </div>

                            @elseif($pendaftaran->status_permohonan == 'Proses')
                                <h2 class="text-3xl font-bold text-blue-800 mb-6">⏳ Permohonan Sedang Diproses</h2>
                                <p class="text-gray-600 mb-8 text-lg leading-relaxed max-w-2xl mx-auto">
                                    Kami telah menerima permohonan Anda dan sedang dalam tahap verifikasi. Tim kami akan meninjau dokumen dan data yang Anda kirimkan.
                                </p>
                                
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-6 inline-flex items-center shadow-lg">
                                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                        <div class="w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                    </div>
                                    <div>
                                        <span class="text-blue-800 font-bold text-lg block">Estimasi Proses: 3 Hari Kerja</span>
                                        <span class="text-blue-600 text-sm">Kami akan menginformasikan hasilnya melalui email</span>
                                    </div>
                                </div>

                            @else
                                <h2 class="text-3xl font-bold text-yellow-700 mb-6">⏱️ Permohonan Menunggu Verifikasi</h2>
                                <p class="text-gray-600 mb-8 text-lg leading-relaxed max-w-2xl mx-auto">
                                    Kami telah menerima permohonan Anda. Harap tunggu sementara tim kami memverifikasi kelengkapan data yang Anda kirimkan.
                                </p>
                                
                                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 border-2 border-yellow-200 rounded-2xl p-6 inline-flex items-center shadow-lg">
                                    <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </div>
                                    <div>
                                        <span class="text-yellow-800 font-bold text-lg block">Estimasi Verifikasi: 3 Hari Kerja</span>
                                        <span class="text-yellow-600 text-sm">Pastikan data yang dikirim sudah lengkap dan benar</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Application Details with Enhanced Design -->
                    <div data-aos="fade-up" 
                         data-aos-delay="300"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-blue-100/30 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent"></div>
                        
                        <div class="p-8 relative z-10">
                            <div class="flex items-center mb-8">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 via-blue-700 to-blue-800 rounded-2xl flex items-center justify-center mr-6 shadow-xl animate-bounce-gentle">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-blue-800 mb-1">Detail Pendaftaran</h3>
                                    <p class="text-blue-600">Informasi lengkap permohonan magang Anda</p>
                                </div>
                            </div>
                            
                            <div class="grid lg:grid-cols-2 gap-8">
                                <!-- Personal Information -->
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 border border-blue-200 shadow-lg">
                                    <h4 class="font-bold text-blue-800 text-lg mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        Informasi Pribadi
                                    </h4>
                                    <div class="space-y-3 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">ID Pendaftaran:</span>
                                            <span class="font-bold text-blue-700">#{{ str_pad($pendaftaran->id, 6, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Nama Lengkap:</span>
                                            <span class="font-medium">{{ $pendaftaran->nama_lengkap }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Email:</span>
                                            <span class="font-medium">{{ $pendaftaran->email }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">No. HP:</span>
                                            <span class="font-medium">{{ $pendaftaran->nomor_hp }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tanggal Daftar:</span>
                                            <span class="font-medium">{{ $pendaftaran->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Academic Information -->
                                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 border border-green-200 shadow-lg">
                                    <h4 class="font-bold text-green-800 text-lg mb-4 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                        </svg>
                                        Informasi Akademik
                                    </h4>
                                    <div class="space-y-3 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Institusi:</span>
                                            <span class="font-medium">{{ $pendaftaran->institusi }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Jurusan:</span>
                                            <span class="font-medium">{{ $pendaftaran->jurusan }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tanggal Masuk:</span>
                                            <span class="font-medium">{{ $pendaftaran->tanggal_masuk?->format('d M Y') ?? 'Belum ditentukan' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Tanggal Keluar:</span>
                                            <span class="font-medium">{{ $pendaftaran->tanggal_keluar?->format('d M Y') ?? 'Belum ditentukan' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Documents -->
                                <div class="lg:col-span-2">
                                    <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6 border border-yellow-200 shadow-lg">
                                        <h4 class="font-bold text-yellow-800 text-lg mb-4 flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                            </svg>
                                            Dokumen Terunggah
                                        </h4>
           `                             <div class="grid md:grid-cols-3 gap-4 text-sm">
                                            <div class="flex items-center justify-between bg-white/60 rounded-xl p-3">
                                                <span class="text-gray-600">Surat Pengantar:</span>
                                                @if($pendaftaran->surat_pengantar_kp)
                                                    <a href="{{ secure_file_url($pendaftaran->surat_pengantar_kp, 'surat_pengantar_kp') }}" target="_blank" 
                                                       class="text-blue-600 hover:text-blue-800 font-medium hover:underline flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Lihat
                                                    </a>
                                                @else
                                                    <span class="text-red-500 font-medium">Belum diunggah</span>
                                                @endif
                                            </div>

                                            <div class="flex items-center justify-between bg-white/60 rounded-xl p-3">
                                                <span class="text-gray-600">Kartu Identitas:</span>
                                                @if($pendaftaran->kartu_identitas)
                                                    <a href="{{ secure_file_url($pendaftaran->kartu_identitas, 'kartu_identitas') }}" target="_blank" 
                                                       class="text-blue-600 hover:text-blue-800 font-medium hover:underline flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Lihat
                                                    </a>
                                                @else
                                                    <span class="text-red-500 font-medium">Belum diunggah</span>
                                                @endif
                                            </div>

                                            <div class="flex items-center justify-between bg-white/60 rounded-xl p-3">
                                                <span class="text-gray-600">CV:</span>
                                                @if($pendaftaran->cv)
                                                    <a href="{{ secure_file_url($pendaftaran->cv, 'cv') }}" target="_blank" 
                                                       class="text-blue-600 hover:text-blue-800 font-medium hover:underline flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                        </svg>
                                                        Lihat
                                                    </a>
                                                @else
                                                    <span class="text-yellow-600 font-medium">Opsional</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    <!-- No Application State - Enhanced -->
                    <div data-aos="fade-up" 
                         data-aos-delay="100"
                         class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl p-12 text-center border border-blue-100/30 relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-blue-600/5 to-transparent"></div>
                        
                        <div class="relative z-10">
                            <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center shadow-2xl">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Status Permohonan</h2>
                            <p class="text-gray-600 text-sm max-w-md mx-auto">
                                Anda belum mengajukan permohonan magang. Silakan lengkapi formulir pendaftaran untuk memulai proses permohonan magang di PLN Nusantara Power.
                            </p>
                            
                            <div class="mt-6">
                                <a href="{{ route('pendaftaran.create') }}" class="inline-block bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-3 px-6 rounded-2xl transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                    <svg class="w-5 h-5 inline-block mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V7h2v2z" clip-rule="evenodd"/>
                                    </svg>
                                    Ajukan Permohonan Magang
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>