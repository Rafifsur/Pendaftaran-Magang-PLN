<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\PendaftaranMagang;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Dashboard extends Component
{
    public $selectedPeriod = 30;
    
    public function mount()
    {
        // Pastikan pengguna sudah login sebelum memeriksa peran
        if (!Auth::check()) {
            Log::warning('Pengguna belum login saat mencoba mengakses dashboard admin. Mengarahkan ke halaman login.');
            // Jika belum login, arahkan ke halaman login
            return redirect()->route('login'); 
        }

        // Dapatkan pengguna yang sudah login
        $user = Auth::user();

        // Periksa apakah pengguna yang login memiliki peran 'admin' atau 'superadmin'
        if (!in_array($user->role, ['admin', 'superadmin'])) {
            Log::warning('Akses ditolak ke dashboard admin untuk pengguna: ' . $user->email . ' dengan peran: ' . $user->role . '. Mengarahkan ke dashboard user.');
            // Jika tidak memiliki peran yang sesuai, arahkan ke dashboard user
            return redirect()->route('dashboard'); 
        } else {
            Log::info('Akses diizinkan ke dashboard admin untuk pengguna: ' . $user->email . ' dengan peran: ' . $user->role);
        }
    }
    
    public function render()
    {
        // Pastikan Auth::user() tersedia sebelum digunakan di sini
        // Jika mount() sudah mengarahkan, baris ini tidak akan dieksekusi untuk non-admin
        if (!Auth::check() || (!in_array(Auth::user()->role, ['admin', 'superadmin']))) {
            // Ini adalah fallback jika entah kenapa mount() tidak mengarahkan
            return view('livewire.user.dashboard')->layout('layouts.app'); // Tampilkan dashboard user
        }

        $stats = $this->getStats();
        $charts = $this->getCharts();
        $recent_pendaftaran = $this->getRecentPendaftaran();
        $recent_activities = $this->getRecentActivities();
        $system_info = $this->getSystemInfo();
        
        return view('livewire.admin.dashboard', compact(
            'stats',
            'charts', 
            'recent_pendaftaran',
            'recent_activities',
            'system_info'
        ))->layout('layouts.admin');
    }
    
    private function getStats()
    {
        $periodDate = Carbon::now()->subDays($this->selectedPeriod);
        
        $totalPendaftaran = 0;
        $newPendaftaran = 0;
        $pendingPendaftaran = 0;
        $prosesPendaftaran = 0;
        $approvedPendaftaran = 0;
        $rejectedPendaftaran = 0;
        
        try {
            $totalPendaftaran = PendaftaranMagang::count();
            $newPendaftaran = PendaftaranMagang::where('created_at', '>=', $periodDate)->count();
            $pendingPendaftaran = PendaftaranMagang::where('status_permohonan', 'Pending')->count();
            $prosesPendaftaran = PendaftaranMagang::where('status_permohonan', 'Proses')->count();
            $approvedPendaftaran = PendaftaranMagang::where('status_permohonan', 'Diterima')->count();
            $rejectedPendaftaran = PendaftaranMagang::where('status_permohonan', 'Ditolak')->count();
        } catch (\Exception $e) {
            \Log::warning('Table pendaftaran_magang tidak ditemukan atau tidak dapat diakses di getStats: ' . $e->getMessage());
        }
        
        return [
            'total_users' => User::count(),
            'new_users' => User::where('created_at', '>=', $periodDate)->count(),
            'total_pendaftaran' => $totalPendaftaran,
            'new_pendaftaran' => $newPendaftaran,
            'pending_pendaftaran' => $pendingPendaftaran,
            'proses_pendaftaran' => $prosesPendaftaran,
            'approved_pendaftaran' => $approvedPendaftaran,
            'rejected_pendaftaran' => $rejectedPendaftaran,
        ];
    }
    
    private function getCharts()
    {
        $weeklyRegistrations = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $count = 0;
            try {
                $count = PendaftaranMagang::whereDate('created_at', $date)->count();
            } catch (\Exception $e) { /* handle error */ }
            $weeklyRegistrations->push((object)['date' => $date, 'count' => $count]);
        }
        
        $statusDistribution = collect();
        try {
            $statusDistribution = PendaftaranMagang::select('status_permohonan as status', DB::raw('count(*) as total'))
                ->groupBy('status_permohonan')
                ->get();
        } catch (\Exception $e) {
            $statusDistribution = collect([
                (object)['status' => 'Pending', 'total' => 0],
                (object)['status' => 'Proses', 'total' => 0],
                (object)['status' => 'Diterima', 'total' => 0],
                (object)['status' => 'Ditolak', 'total' => 0],
            ]);
        }
        
        $bidangStats = collect();
        try {
            $bidangStats = PendaftaranMagang::select('bidang_minat_magang', DB::raw('count(*) as total'))
                ->groupBy('bidang_minat_magang')
                ->orderBy('total', 'desc')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            $bidangStats = collect([
                (object)['bidang_minat_magang' => 'Teknologi Informasi', 'total' => 0],
                (object)['bidang_minat_magang' => 'Kelistrikan', 'total' => 0],
                (object)['bidang_minat_magang' => 'Pembangkit', 'total' => 0],
            ]);
        }
        
        $monthlyTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->month;
            $year = Carbon::now()->subMonths($i)->year;
            $count = 0;
            try {
                $count = PendaftaranMagang::whereMonth('created_at', $month)->whereYear('created_at', $year)->count();
            } catch (\Exception $e) { /* handle error */ }
            $monthlyTrend->push((object)['month' => $month, 'year' => $year, 'count' => $count]);
        }
        
        return [
            'weekly_registrations' => $weeklyRegistrations,
            'status_distribution' => $statusDistribution,
            'bidang_stats' => $bidangStats,
            'monthly_trend' => $monthlyTrend,
        ];
    }
    
    private function getRecentPendaftaran()
    {
        try {
            return PendaftaranMagang::latest()->take(10)->get();
        } catch (\Exception $e) {
            return collect();
        }
    }
    
    private function getRecentActivities()
    {
        return collect([
            (object)[
                'action' => 'create',
                'description' => 'menambahkan pendaftar baru',
                'admin' => (object)['name' => Auth::user()->name ?? 'Admin'],
                'created_at' => Carbon::now()->subMinutes(5)
            ],
            (object)[
                'action' => 'update',
                'description' => 'memperbarui status pendaftaran',
                'admin' => (object)['name' => Auth::user()->name ?? 'Admin'],
                'created_at' => Carbon::now()->subMinutes(15)
            ],
            (object)[
                'action' => 'approve',
                'description' => 'menyetujui pendaftaran magang',
                'admin' => (object)['name' => Auth::user()->name ?? 'Admin'],
                'created_at' => Carbon::now()->subHours(1)
            ],
            (object)[
                'action' => 'review',
                'description' => 'mereview dokumen pendaftaran',
                'admin' => (object)['name' => Auth::user()->name ?? 'Admin'],
                'created_at' => Carbon::now()->subHours(2)
            ]
        ]);
    }
    
    private function getSystemInfo()
    {
        $totalSpace = 0; $freeSpace = 0; $usedSpace = 0; $percentage = 0;
        try {
            $path = storage_path();
            if (function_exists('disk_total_space') && function_exists('disk_free_space')) {
                $totalSpace = disk_total_space($path) ?: 1;
                $freeSpace = disk_free_space($path) ?: 0;
                $usedSpace = $totalSpace - $freeSpace;
                $percentage = round(($usedSpace / $totalSpace) * 100, 1);
            }
        } catch (\Exception $e) {
            $totalSpace = 100 * 1024 * 1024 * 1024;
            $usedSpace = 50 * 1024 * 1024 * 1024;
            $percentage = 50;
        }
        
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'disk_usage' => [
                'total' => $this->formatBytes($totalSpace),
                'used' => $this->formatBytes($usedSpace),
                'percentage' => $percentage
            ],
            'memory_usage' => [
                'current' => $this->formatBytes(memory_get_usage()),
                'peak' => $this->formatBytes(memory_get_peak_usage())
            ]
        ];
    }
    
    private function formatBytes($bytes, $precision = 2)
    {
        if ($bytes == 0) return '0 B';
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
