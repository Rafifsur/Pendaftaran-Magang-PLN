{{-- resources/views/livewire/admin/dashboard.blade.php --}}

{{-- Pastikan seluruh konten tampilan dibungkus dalam satu tag HTML akar. --}}
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard Admin</h1> {{-- Diperbarui judul --}}
                    <p class="text-gray-600">Selamat datang, {{ Auth::user()->name ?? 'Admin' }}!</p> {{-- Tambahkan sapaan --}}
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Period Filter -->
                    <select wire:model.live="selectedPeriod" 
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="7">7 Hari Terakhir</option>
                        <option value="30">30 Hari Terakhir</option>
                        <option value="90">90 Hari Terakhir</option>
                        <option value="365">1 Tahun Terakhir</option>
                    </select>
                    
                    <!-- Refresh Button -->
                    <button wire:click="$refresh" 
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Total Users</p>
                        <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($stats['total_users']) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-sm text-green-600 font-medium">+{{ $stats['new_users'] }}</span>
                            <span class="text-sm text-gray-500 ml-1">baru</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Pendaftaran -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Total Pendaftaran</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ number_format($stats['total_pendaftaran']) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-sm text-green-600 font-medium">+{{ $stats['new_pendaftaran'] }}</span>
                            <span class="text-sm text-gray-500 ml-1">periode ini</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending Approval -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Menunggu Persetujuan</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ number_format($stats['pending_pendaftaran']) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-sm text-yellow-600 font-medium">Perlu tindakan</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Approved -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Disetujui</p>
                        <p class="text-3xl font-bold text-purple-600 mt-1">{{ number_format($stats['approved_pendaftaran']) }}</p>
                        <div class="flex items-center mt-2">
                            <span class="text-sm text-red-600 font-medium">{{ $stats['rejected_pendaftaran'] }}</span>
                            <span class="text-sm text-gray-500 ml-1">ditolak</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Weekly Registrations Chart -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Pendaftaran 7 Hari Terakhir</h3>
                    <div class="text-sm text-gray-500">
                        Total: {{ $charts['weekly_registrations']->sum('count') }}
                    </div>
                </div>
                
                <div class="h-64 flex items-end justify-between space-x-2">
                    @foreach($charts['weekly_registrations'] as $day)
                        @php
                            $maxCount = $charts['weekly_registrations']->max('count') ?: 1;
                            $height = ($day->count / $maxCount) * 220;
                        @endphp
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg hover:from-blue-600 hover:to-blue-500 transition-colors" 
                                 style="height: {{ $height }}px; min-height: 8px;">
                            </div>
                            <span class="text-xs text-gray-600 mt-2 font-medium">{{ \Carbon\Carbon::parse($day->date)->format('D') }}</span>
                            <span class="text-xs text-gray-500">{{ $day->count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Distribusi Status</h3>
                
                <div class="space-y-4">
                    @foreach($charts['status_distribution'] as $status)
                        @php
                            $total = $charts['status_distribution']->sum('total');
                            $percentage = $total > 0 ? ($status->total / $total) * 100 : 0;
                            $colorClass = match($status->status) {
                                'Pending' => 'bg-yellow-500', // Sesuaikan dengan nilai enum
                                'Proses' => 'bg-blue-500',   // Sesuaikan dengan nilai enum
                                'Diterima' => 'bg-green-500', // Sesuaikan dengan nilai enum
                                'Ditolak' => 'bg-red-500',   // Sesuaikan dengan nilai enum
                                default => 'bg-gray-500'
                            };
                            $bgColorClass = match($status->status) {
                                'Pending' => 'bg-yellow-100',
                                'Proses' => 'bg-blue-100',
                                'Diterima' => 'bg-green-100',
                                'Ditolak' => 'bg-red-100',
                                default => 'bg-gray-100'
                            };
                        @endphp
                        
                        <div class="flex items-center justify-between p-3 {{ $bgColorClass }} rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-4 h-4 {{ $colorClass }} rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700 capitalize">{{ ucfirst($status->status) }}</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-20 bg-gray-200 rounded-full h-2">
                                    <div class="{{ $colorClass }} h-2 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 w-12 text-right">{{ $status->total }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Second Row Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
           

            <!-- Monthly Trend -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Tren 6 Bulan Terakhir</h3>
                
                <div class="h-64 flex items-end justify-between space-x-2">
                    @foreach($charts['monthly_trend'] as $month)
                        @php
                            $maxCount = $charts['monthly_trend']->max('count') ?: 1;
                            $height = ($month->count / $maxCount) * 220;
                            $monthName = \Carbon\Carbon::create(null, $month->month, 1)->format('M');
                        @endphp
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-gradient-to-t from-purple-500 to-purple-400 rounded-t-lg hover:from-purple-600 hover:to-purple-500 transition-colors" 
                                 style="height: {{ $height }}px; min-height: 8px;">
                            </div>
                            <span class="text-xs text-gray-600 mt-2 font-medium">{{ $monthName }}</span>
                            <span class="text-xs text-gray-500">{{ $month->count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        

        <!-- Recent Pendaftaran -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Pendaftaran Terbaru</h3>
                    
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recent_pendaftaran as $pendaftaran)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $pendaftaran->nama_lengkap }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $pendaftaran->email }}
                                </td>
            
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClass = match($pendaftaran->status_permohonan) {
                                            'Pending' => 'bg-yellow-100 text-yellow-800',
                                            'Proses' => 'bg-blue-100 text-blue-800',
                                            'Diterima' => 'bg-green-100 text-green-800',
                                            'Ditolak' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                        {{ $pendaftaran->status_permohonan }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $pendaftaran->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada pendaftaran
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
