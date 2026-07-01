<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PendaftaranMagang;
use App\Models\User;
use App\Models\AdminActivity;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class PendaftaranManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10;
    
    public $selectedPendaftaran = [];
    public $selectAll = false;
    
    public $showModal = false;
    public $modalType = 'view';
    public $selectedItem = null;
    public $adminNotes = '';
    public $rejectionReason = '';
    
    // Export properties
    public $showExportModal = false;
    public $exportFormat = 'csv';
    public $exportDateFrom = '';
    public $exportDateTo = '';
    public $exportStatus = 'all';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'sortBy' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function mount()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedPendaftaran = $this->getPendaftaran()->pluck('id')->toArray();
        } else {
            $this->selectedPendaftaran = [];
        }
    }

    public function openModal($type, $id = null)
    {
        $this->modalType = $type;
        $this->showModal = true;
        
        if ($id) {
            $this->selectedItem = PendaftaranMagang::with('user')->find($id); 
        }
        
        $this->adminNotes = $this->selectedItem->keterangan_admin ?? '';
        $this->rejectionReason = $this->selectedItem->keterangan_admin ?? '';
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedItem = null;
        $this->adminNotes = '';
        $this->rejectionReason = '';
    }

    public function approvePendaftaran()
    {
        if (!$this->selectedItem) return;

        $this->selectedItem->update([
            'status_permohonan' => 'Diterima',
            'keterangan_admin' => $this->adminNotes
        ]);

        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log(
                'approve_application',
                Auth::id(),
                $this->selectedItem,
                "Approved application for {$this->selectedItem->nama_lengkap}"
            );
        }

        $this->closeModal();
        session()->flash('success', 'Pendaftaran berhasil disetujui!');
        $this->resetPage(); // Refresh halaman setelah aksi
    }

    public function rejectPendaftaran()
    {
        if (!$this->selectedItem || !$this->rejectionReason) return;

        $this->selectedItem->update([
            'status_permohonan' => 'Ditolak',
            'keterangan_admin' => $this->rejectionReason
        ]);

        if (class_exists(AdminActivity::class) && method_exists(AdminActivity::class, 'log')) {
            AdminActivity::log(
                'reject_application',
                Auth::id(),
                $this->selectedItem,
                "Rejected application for {$this->selectedItem->nama_lengkap} with reason: {$this->rejectionReason}"
            );
        }

        $this->closeModal();
        session()->flash('success', 'Pendaftaran berhasil ditolak!');
        $this->resetPage(); // Refresh halaman setelah aksi
    }

    public function bulkAction($action)
    {
        if (empty($this->selectedPendaftaran)) return;

        $count = 0;
        foreach ($this->selectedPendaftaran as $id) {
            $pendaftaran = PendaftaranMagang::find($id);
            if ($pendaftaran && $pendaftaran->status_permohonan === 'Pending') {
                $newStatus = '';
                $actionText = '';
                switch ($action) {
                    case 'approved':
                        $newStatus = 'Diterima';
                        $actionText = 'Bulk Approved';
                        break;
                    case 'rejected':
                        $newStatus = 'Ditolak';
                        $actionText = 'Bulk Rejected';
                        break;
                    case 'proses':
                        $newStatus = 'Proses';
                        $actionText = 'Bulk Processed';
                        break;
                    default:
                        continue 2;
                }

                $pendaftaran->update([
                    'status_permohonan' => $newStatus,
                    'keterangan_admin' => "{$actionText} action by " . (Auth::user()->name ?? 'Admin')
                ]);
                $count++;
            }
        }

        $this->selectedPendaftaran = [];
        $this->selectAll = false;
        
        session()->flash('success', "{$count} pendaftaran berhasil di{$action}!");
        $this->resetPage(); // Refresh halaman setelah aksi
    }

    public function exportData()
    {
        $this->exportDateFrom = '';
        $this->exportDateTo = '';
        $this->exportStatus = $this->statusFilter;
        $this->showExportModal = true;
    }

    public function closeExportModal()
    {
        $this->showExportModal = false;
        $this->exportFormat = 'csv';
        $this->exportDateFrom = '';
        $this->exportDateTo = '';
        $this->exportStatus = 'all';
    }

    public function processExport()
    {
        $params = [
            'status' => $this->exportStatus !== 'all' ? $this->exportStatus : null,
            'tanggal_dari' => $this->exportDateFrom ?: null,
            'tanggal_sampai' => $this->exportDateTo ?: null,
        ];

        // Filter null values
        $params = array_filter($params);
        $queryString = http_build_query($params);

        $routes = [
            'csv' => 'admin.export.csv',
            'excel' => 'admin.export.excel', 
            'pdf' => 'admin.export.pdf'
        ];

        $url = route($routes[$this->exportFormat]) . ($queryString ? '?' . $queryString : '');
        
        $this->closeExportModal();
        session()->flash('success', 'Export sedang diproses, file akan diunduh otomatis.');
        
        // Redirect ke URL export
        return redirect()->to($url);
    }

    private function getPendaftaran()
    {
        return PendaftaranMagang::with('user')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('nama_lengkap', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('nomor_hp', 'like', '%' . $this->search . '%')
                      ->orWhere('institusi', 'like', '%' . $this->search . '%')
                      ->orWhere('jurusan', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function($query) {
                $query->where('status_permohonan', $this->statusFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function render()
    {
        $pendaftaran = $this->getPendaftaran();
        
        $stats = [
            'total' => PendaftaranMagang::count(),
            'pending' => PendaftaranMagang::where('status_permohonan', 'Pending')->count(),
            'proses' => PendaftaranMagang::where('status_permohonan', 'Proses')->count(),
            'approved' => PendaftaranMagang::where('status_permohonan', 'Diterima')->count(),
            'rejected' => PendaftaranMagang::where('status_permohonan', 'Ditolak')->count(),
        ];

        return view('livewire.admin.pendaftaran-management', [
            'pendaftaran' => $pendaftaran,
            'stats' => $stats,
        ]);
    }
}
