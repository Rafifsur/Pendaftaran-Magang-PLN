<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\PendaftaranMagang; // Diubah dari Pendaftaran ke PendaftaranMagang
use App\Models\User;
use App\Models\AdminActivity; // Pastikan model ini ada jika Anda menggunakannya
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Reports extends Component
{
    public $selectedReport = 'overview';
    public $dateFrom;
    public $dateTo;
    public $exportFormat = 'csv';
    
    // Export properties
    public $showExportModal = false;
    
    public function mount()
    {
        $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = Carbon::now()->format('Y-m-d');
    }

    public function render()
    {
        $data = [];

        switch ($this->selectedReport) {
            case 'overview':
                $data = $this->getOverviewData();
                break;
            case 'pendaftaran':
                $data = $this->getPendaftaranData();
                break;
            case 'users':
                $data = $this->getUserData();
                break;
            case 'activities':
                $data = $this->getActivityData();
                break;
        }

        return view('livewire.admin.reports', compact('data'));
    }

    private function getOverviewData()
    {
        return [
            'total_users' => User::count(),
            'total_pendaftaran' => PendaftaranMagang::count(), // Menggunakan PendaftaranMagang
            'pending_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Pending')->count(), // Menggunakan status_permohonan
            'proses_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Proses')->count(), // Menambahkan Proses
            'approved_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Diterima')->count(), // Menggunakan status_permohonan
            'rejected_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Ditolak')->count(), // Menggunakan status_permohonan
            'monthly_registrations' => $this->getMonthlyRegistrations(),
            // 'bidang_stats' => $this->getBidangStats(), // Dihapus
        ];
    }

    private function getPendaftaranData()
    {
        return PendaftaranMagang::with(['user']) // Menggunakan PendaftaranMagang, reviewer dihapus jika tidak ada
            ->whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->get()
            ->groupBy('status_permohonan'); // Menggunakan status_permohonan
    }

    private function getUserData()
    {
        return [
            'new_users' => User::whereBetween('created_at', [$this->dateFrom, $this->dateTo])->count(),
            'active_users' => User::where('is_active', true)->count(),
            'role_distribution' => User::select('role', DB::raw('count(*) as total'))
                ->groupBy('role')
                ->get(),
        ];
    }

    private function getActivityData()
    {
        // Pastikan AdminActivity model ada dan memiliki relasi 'admin' jika digunakan
        if (class_exists(AdminActivity::class)) {
            return AdminActivity::with('admin')
                ->whereBetween('created_at', [$this->dateFrom, $this->dateTo])
                ->latest()
                ->get();
        }
        return collect(); // Return empty collection if model doesn't exist
    }

    private function getMonthlyRegistrations()
    {
        return PendaftaranMagang::select( // Menggunakan PendaftaranMagang
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    // private function getBidangStats() // Dihapus
    // {
    //     return PendaftaranMagang::select('bidang_minat_magang', DB::raw('count(*) as total'))
    //         ->groupBy('bidang_minat_magang')
    //         ->orderBy('total', 'desc')
    //         ->get();
    // }

    public function exportReport()
    {
        $this->showExportModal = true;
    }

    public function closeExportModal()
    {
        $this->showExportModal = false;
    }

    public function processExport()
    {
        $params = [
            'date_from' => $this->dateFrom,
            'date_to' => $this->dateTo,
            'format' => $this->exportFormat,
        ];

        $params = array_filter($params);
        $queryString = http_build_query($params);

        $routes = [
            'overview' => 'admin.reports.export.overview',
            'pendaftaran' => 'admin.reports.export.pendaftaran',
            'users' => 'admin.reports.export.users',
            'activities' => 'admin.reports.export.activities'
        ];

        $url = route($routes[$this->selectedReport]) . '?' . $queryString;
        
        $this->closeExportModal();
        session()->flash('success', 'Export sedang diproses, file akan diunduh otomatis.');
        
        return redirect()->to($url);
    }
}
