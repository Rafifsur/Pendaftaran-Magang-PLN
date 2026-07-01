{{-- resources/views/livewire/admin/pendaftaran-management.blade.php --}}

<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manajemen Pendaftaran Magang</h1>
                    <p class="text-gray-600">Kelola semua permohonan pendaftaran magang.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Export Button -->
                    <button wire:click="exportData" 
                            wire:loading.attr="disabled" wire:target="exportData"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors wire:loading:opacity-75 wire:loading:cursor-not-allowed">
                        <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        Export
                    </button>
                    
                    <!-- Refresh Button -->
                    <button wire:click="$refresh" 
                            wire:loading.attr="disabled" wire:target="$refresh"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors wire:loading:opacity-75 wire:loading:cursor-not-allowed">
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
        <!-- Stats Overview for Pendaftaran Management -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Pendaftaran -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <p class="text-sm text-gray-600 font-medium">Total Pendaftaran</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ number_format($stats['total']) }}</p>
            </div>
            <!-- Pending -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <p class="text-sm text-gray-600 font-medium">Pending</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1">{{ number_format($stats['pending']) }}</p>
            </div>
            <!-- Proses -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <p class="text-sm text-gray-600 font-medium">Proses</p>
                <p class="text-3xl font-bold text-blue-500 mt-1">{{ number_format($stats['proses']) }}</p>
            </div>
            <!-- Approved -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <p class="text-sm text-gray-600 font-medium">Diterima</p>
                <p class="text-3xl font-bold text-green-600">{{ number_format($stats['approved']) }}</p>
            </div>
            <!-- Rejected -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <p class="text-sm text-gray-600 font-medium">Ditolak</p>
                <p class="text-3xl font-bold text-red-600">{{ number_format($stats['rejected']) }}</p>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6 flex flex-col md:flex-row space-y-4 md:space-y-0 md:space-x-4">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama, email, atau institusi..."
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            
            <select wire:model.live="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="all">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Proses">Proses</option>
                <option value="Diterima">Diterima</option>
                <option value="Ditolak">Ditolak</option>
            </select>
        </div>

        <!-- Pendaftaran Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Daftar Pendaftaran</h3>
                <div class="flex items-center space-x-3">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 mr-2">
                        Pilih Semua
                    </label>
                    @if(count($selectedPendaftaran) > 0)
                        <div class="relative">
                            <button class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-600 transition-colors"
                                    onclick="Livewire.dispatch('openBulkActionMenu')">
                                Aksi Massal ({{ count($selectedPendaftaran) }})
                            </button>
                            {{-- Dropdown untuk Aksi Massal --}}
                            <div x-data="{ open: false }" @openBulkActionMenu.window="open = true" @click.away="open = false" class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-10" x-show="open" x-transition>
                                <div class="py-1" role="menu" aria-orientation="vertical" aria-labelledby="options-menu">
                                    <a href="#" wire:click.prevent="bulkAction('Diterima')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Setujui</a>
                                    <a href="#" wire:click.prevent="bulkAction('Ditolak')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Tolak</a>
                                    <a href="#" wire:click.prevent="bulkAction('Proses')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Set Proses</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" wire:model.live="selectAll" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            </th>
                            <th wire:click="sortBy('nama_lengkap')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Nama Lengkap
                                @if($sortBy === 'nama_lengkap')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th wire:click="sortBy('email')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Email
                                @if($sortBy === 'email')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th wire:click="sortBy('institusi')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Institusi
                                @if($sortBy === 'institusi')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th wire:click="sortBy('jurusan')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Jurusan
                                @if($sortBy === 'jurusan')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dokumen</th> {{-- Kolom baru --}}
                            <th wire:click="sortBy('status_permohonan')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Status
                                @if($sortBy === 'status_permohonan')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th wire:click="sortBy('created_at')" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase cursor-pointer">
                                Tanggal Pengajuan
                                @if($sortBy === 'created_at')
                                    <span class="ml-1">{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($pendaftaran as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" wire:model.live="selectedPendaftaran" value="{{ $item->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $item->nama_lengkap }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->institusi }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->jurusan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"> {{-- Kolom Dokumen --}}
                                    <div class="flex flex-col space-y-1">
                                        @if($item->surat_pengantar_kp)
                                            <a href="{{ secure_file_url($item->surat_pengantar_kp, 'surat_pengantar_kp') }}" target="_blank" class="text-blue-600 hover:underline text-xs">Surat KP <span class="text-gray-400">✅</span></a>
                                        @else
                                            <span class="text-red-500 text-xs">Surat KP <span class="text-gray-400">❌</span></span>
                                        @endif
                                        @if($item->kartu_identitas)
                                            <a href="{{ secure_file_url($item->kartu_identitas, 'kartu_identitas') }}" target="_blank" class="text-blue-600 hover:underline text-xs">Identitas <span class="text-gray-400">✅</span></a>
                                        @else
                                            <span class="text-red-500 text-xs">Identitas <span class="text-gray-400">❌</span></span>
                                        @endif
                                        @if($item->cv)
                                            <a href="{{ Storage::url($item->cv) }}" target="_blank" class="text-blue-600 hover:underline text-xs">CV <span class="text-gray-400">✅</span></a>
                                        @else
                                            <span class="text-gray-500 text-xs">CV <span class="text-gray-400">N/A</span></span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClass = match($item->status_permohonan) {
                                            'Pending' => 'bg-yellow-100 text-yellow-800',
                                            'Proses' => 'bg-blue-100 text-blue-800',
                                            'Diterima' => 'bg-green-100 text-green-800',
                                            'Ditolak' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                        {{ $item->status_permohonan }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button wire:click="openModal('view', {{ $item->id }})" 
                                            wire:loading.attr="disabled" wire:target="openModal('view', {{ $item->id }})"
                                            class="text-blue-600 hover:text-blue-900 mr-3 wire:loading:opacity-75 wire:loading:cursor-not-allowed">Lihat</button>
                                    @if($item->status_permohonan === 'Pending' || $item->status_permohonan === 'Proses')
                                        <button wire:click="openModal('approve', {{ $item->id }})" 
                                                wire:loading.attr="disabled" wire:target="openModal('approve', {{ $item->id }})"
                                                class="text-green-600 hover:text-green-900 mr-3 wire:loading:opacity-75 wire:loading:cursor-not-allowed">Setujui</button>
                                        <button wire:click="openModal('reject', {{ $item->id }})" 
                                                wire:loading.attr="disabled" wire:target="openModal('reject', {{ $item->id }})"
                                                class="text-red-600 hover:text-red-900 wire:loading:opacity-75 wire:loading:cursor-not-allowed">Tolak</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500"> {{-- colspan disesuaikan --}}
                                    Tidak ada pendaftaran yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4">
                {{ $pendaftaran->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
            <div class="relative p-8 bg-white w-full max-w-lg mx-auto rounded-lg shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-4">
                    @if($modalType === 'view') Detail Pendaftaran
                    @elseif($modalType === 'approve') Setujui Pendaftaran
                    @elseif($modalType === 'reject') Tolak Pendaftaran
                    @endif
                </h3>

                <button wire:click="closeModal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                @if($selectedItem)
                    <div class="space-y-4 text-gray-700 text-sm">
                        <p><strong>Nama Lengkap:</strong> {{ $selectedItem->nama_lengkap }}</p>
                        <p><strong>Email:</strong> {{ $selectedItem->email }}</p>
                        <p><strong>Nomor HP:</strong> {{ $selectedItem->nomor_hp }}</p>
                        <p><strong>Institusi:</strong> {{ $selectedItem->institusi }}</p>
                        <p><strong>Jurusan:</strong> {{ $selectedItem->jurusan }}</p>
                        <p><strong>Tanggal Masuk:</strong> {{ $selectedItem->tanggal_masuk?->format('d M Y') ?? '-' }}</p>
                        <p><strong>Tanggal Keluar:</strong> {{ $selectedItem->tanggal_keluar?->format('d M Y') ?? '-' }}</p>
                        <p><strong>Status Permohonan:</strong> {{ $selectedItem->status_permohonan }}</p>
                        <p><strong>Tanggal Pengajuan:</strong> {{ $selectedItem->created_at?->format('d M Y H:i') ?? '-' }}</p>
                        <p><strong>Keterangan Admin:</strong> {{ $selectedItem->keterangan_admin ?? '-' }}</p>

                        <div class="pt-4 border-t border-gray-200">
                            <p class="font-semibold mb-2">Dokumen:</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4"> {{-- Menggunakan grid untuk tampilan kotak --}}
                                {{-- Surat Pengantar KP --}}
                                <div class="border border-gray-200 rounded-lg p-3 flex items-center space-x-2 bg-white shadow-sm">
                                    <svg class="w-6 h-6 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L14.414 5A2 2 0 0115 6.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h7V6.414L12.414 4H6z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <span class="font-medium text-gray-800 block">Surat Pengantar KP</span>
                                        @if($selectedItem->surat_pengantar_kp)
                                            <a href="{{ secure_file_url($selectedItem->surat_pengantar_kp, 'surat_pengantar_kp') }}" target="_blank" class="text-blue-600 hover:underline text-xs">Lihat Dokumen</a>
                                        @else
                                            <span class="text-red-500 text-xs">Belum diunggah</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Kartu Identitas --}}
                                <div class="border border-gray-200 rounded-lg p-3 flex items-center space-x-2 bg-white shadow-sm">
                                    <svg class="w-6 h-6 text-indigo-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <span class="font-medium text-gray-800 block">Kartu Identitas</span>
                                        @if($selectedItem->kartu_identitas)
                                            <a href="{{ secure_file_url($selectedItem->kartu_identitas, 'kartu_identitas') }}" target="_blank" class="text-blue-600 hover:underline text-xs">Lihat Dokumen</a>
                                        @else
                                            <span class="text-red-500 text-xs">Belum diunggah</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- CV --}}
                                <div class="border border-gray-200 rounded-lg p-3 flex items-center space-x-2 bg-white shadow-sm">
                                    <svg class="w-6 h-6 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                                        <path fill-rule="evenodd" d="M8 7a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1zm1 3a1 1 0 100 2h2a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <div>
                                        <span class="font-medium text-gray-800 block">CV (Opsional)</span>
                                        @if($selectedItem->cv)
                                            <a href="{{ secure_file_url($selectedItem->cv, 'cv') }}" target="_blank" class="text-blue-600 hover:underline text-xs">Lihat Dokumen</a>
                                        @else
                                            <span class="text-gray-500 text-xs">Tidak diunggah</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($modalType === 'approve')
                        <div class="mt-6">
                            <label for="adminNotes" class="block text-sm font-medium text-gray-700">Catatan Admin (Opsional):</label>
                            <textarea wire:model="adminNotes" id="adminNotes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div class="mt-6 flex justify-end space-x-3">
                            <button wire:click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                            <button type="button" wire:click="approvePendaftaran" 
                                    wire:loading.attr="disabled" wire:target="approvePendaftaran"
                                    class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-md hover:bg-green-700 wire:loading:opacity-75 wire:loading:cursor-not-allowed">Setujui</button>
                        </div>
                    @elseif($modalType === 'reject')
                        <div class="mt-6">
                            <label for="rejectionReason" class="block text-sm font-medium text-gray-700">Alasan Penolakan:</label>
                            <textarea wire:model="rejectionReason" id="rejectionReason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                            @error('rejectionReason') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="mt-6 flex justify-end space-x-3">
                            <button wire:click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                            <button type="button" wire:click="rejectPendaftaran" 
                                    wire:loading.attr="disabled" wire:target="rejectPendaftaran"
                                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 wire:loading:opacity-75 wire:loading:cursor-not-allowed">Tolak</button>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">Memuat detail pendaftaran...</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Export Modal --}}
    @if($showExportModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 transition-opacity" wire:click="closeExportModal">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Export Data Pendaftaran</h3>
                            <div class="mt-4 text-left">
                                <!-- Format Selection -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Format Export</label>
                                    <select wire:model="exportFormat" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="csv">CSV</option>
                                        <option value="excel">Excel</option>
                                        <option value="pdf">PDF</option>
                                    </select>
                                </div>

                                <!-- Date Range -->
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dari</label>
                                        <input type="date" wire:model="exportDateFrom" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sampai</label>
                                        <input type="date" wire:model="exportDateTo" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                    </div>
                                </div>

                                <!-- Status Filter -->
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                                    <select wire:model="exportStatus" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="all">Semua Status</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Proses">Proses</option>
                                        <option value="Diterima">Diterima</option>
                                        <option value="Ditolak">Ditolak</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                        <button wire:click="processExport" 
                                wire:loading.attr="disabled" wire:target="processExport"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:col-start-2 sm:text-sm wire:loading:opacity-75 wire:loading:cursor-not-allowed">
                            <span wire:loading.remove wire:target="processExport">Download</span>
                            <span wire:loading wire:target="processExport">Memproses...</span>
                        </button>
                        <button wire:click="closeExportModal" 
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
