<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Timeline Magang</h1>
                <p class="text-gray-600">Jadwal kegiatan dan tahapan program magang di PT PLN Nusantara Power</p>
            </div>
        </div>

        <!-- Timeline Content -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                @if($timeline->count() > 0)
                    <div class="relative">
                        <!-- Timeline line -->
                        <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300"></div>
                        
                        <div class="space-y-8">
                            @foreach($timeline as $index => $item)
                                <div class="relative flex items-start">
                                    <!-- Timeline dot -->
                                    <div class="relative z-10 flex items-center justify-center w-16 h-16 bg-white border-4 
                                        @if($index == 0) border-green-500
                                        @elseif($index == 1) border-blue-500
                                        @elseif($index == 2) border-yellow-500
                                        @else border-gray-400
                                        @endif
                                        rounded-full">
                                        <div class="w-6 h-6 
                                            @if($index == 0) bg-green-500
                                            @elseif($index == 1) bg-blue-500
                                            @elseif($index == 2) bg-yellow-500
                                            @else bg-gray-400
                                            @endif
                                            rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ $index + 1 }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Timeline content -->
                                    <div class="ml-6 flex-1">
                                        <div class="bg-gray-50 rounded-lg p-6 hover:bg-gray-100 transition-colors">
                                            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-3">
                                                <h3 class="text-lg font-bold text-gray-800">{{ $item->tahap }}</h3>
                                                <div class="text-sm text-gray-600 mt-1 md:mt-0">
                                                    @if($item->tanggal_mulai)
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                                            @if($index == 0) bg-green-100 text-green-800
                                                            @elseif($index == 1) bg-blue-100 text-blue-800
                                                            @elseif($index == 2) bg-yellow-100 text-yellow-800
                                                            @else bg-gray-100 text-gray-800
                                                            @endif">
                                                            📅 {{ $item->tanggal_mulai->format('d M Y') }}
                                                            @if($item->tanggal_selesai && $item->tanggal_selesai != $item->tanggal_mulai)
                                                                - {{ $item->tanggal_selesai->format('d M Y') }}
                                                            @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            @if($item->deskripsi)
                                                <p class="text-gray-700 leading-relaxed">{{ $item->deskripsi }}</p>
                                            @endif
                                            
                                            <!-- Status indicator -->
                                            <div class="mt-4">
                                                @php
                                                    $now = now();
                                                    $status = 'upcoming';
                                                    if ($item->tanggal_mulai && $now->gte($item->tanggal_mulai)) {
                                                        if ($item->tanggal_selesai && $now->lte($item->tanggal_selesai)) {
                                                            $status = 'ongoing';
                                                        } elseif ($item->tanggal_selesai && $now->gt($item->tanggal_selesai)) {
                                                            $status = 'completed';
                                                        } else {
                                                            $status = 'ongoing';
                                                        }
                                                    }
                                                @endphp
                                                
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($status == 'completed') bg-green-100 text-green-800
                                                    @elseif($status == 'ongoing') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    @if($status == 'completed')
                                                        ✅ Selesai
                                                    @elseif($status == 'ongoing')
                                                        🔄 Berlangsung
                                                    @else
                                                        ⏳ Akan Datang
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- Empty state -->
                    <div class="text-center py-12">
                        <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">Timeline Belum Tersedia</h3>
                        <p class="text-gray-600">Timeline untuk program magang akan diumumkan segera</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Informasi Penting</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Timeline dapat berubah sewaktu-waktu sesuai dengan kondisi operasional</li>
                            <li>Peserta magang wajib mengikuti seluruh tahapan yang telah ditentukan</li>
                            <li>Informasi lebih lanjut akan disampaikan melalui email atau sistem ini</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


