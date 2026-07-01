<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendaftaranMagang;
use App\Models\User;
use App\Models\AdminActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ReportsController extends Controller
{
    /**
     * Export overview report
     */
    public function exportOverview(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');

        $data = $this->getOverviewData($dateFrom, $dateTo);

        return $this->generateExport($data, $format, 'overview_report');
    }

    /**
     * Export pendaftaran report
     */
    public function exportPendaftaran(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');

        $data = $this->getPendaftaranData($dateFrom, $dateTo);

        return $this->generateExport($data, $format, 'pendaftaran_report');
    }

    /**
     * Export users report
     */
    public function exportUsers(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');

        $data = $this->getUserData($dateFrom, $dateTo);

        return $this->generateExport($data, $format, 'users_report');
    }

    /**
     * Export activities report
     */
    public function exportActivities(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $format = $request->get('format', 'csv');

        $data = $this->getActivityData($dateFrom, $dateTo);

        return $this->generateExport($data, $format, 'activities_report');
    }

    private function generateExport($data, $format, $reportType)
    {
        $filename = $reportType . '_' . date('Y_m_d_H_i_s');

        switch ($format) {
            case 'csv':
                return $this->exportToCSV($data, $filename, $reportType);
            case 'excel':
                return $this->exportToExcel($data, $filename, $reportType);
            case 'pdf':
                return $this->exportToPDF($data, $filename, $reportType);
            default:
                return $this->exportToCSV($data, $filename, $reportType);
        }
    }

    private function exportToCSV($data, $filename, $reportType)
    {
        $filename .= '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data, $reportType) {
            $file = fopen('php://output', 'w');
            fprintf($file, "\xEF\xBB\xBF"); // UTF-8 BOM

            switch ($reportType) {
                case 'overview_report':
                    $this->writeOverviewCSV($file, $data);
                    break;
                case 'pendaftaran_report':
                    $this->writePendaftaranCSV($file, $data);
                    break;
                case 'users_report':
                    $this->writeUsersCSV($file, $data);
                    break;
                case 'activities_report':
                    $this->writeActivitiesCSV($file, $data);
                    break;
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function exportToExcel($data, $filename, $reportType)
    {
        $filename .= '.xls';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data, $reportType) {
            echo "<meta charset='utf-8'>";
            echo "<table border='1'>";
            
            switch ($reportType) {
                case 'overview_report':
                    $this->writeOverviewExcel($data);
                    break;
                case 'pendaftaran_report':
                    $this->writePendaftaranExcel($data);
                    break;
                case 'users_report':
                    $this->writeUsersExcel($data);
                    break;
                case 'activities_report':
                    $this->writeActivitiesExcel($data);
                    break;
            }
            
            echo "</table>";
        };

        return Response::stream($callback, 200, $headers);
    }

    private function exportToPDF($data, $filename, $reportType)
    {
        // Map report type to appropriate template
        $templateMap = [
            'overview_report' => 'pdf.reports.overview',
            'pendaftaran_report' => 'pdf.reports.pendaftaran', 
            'users_report' => 'pdf.reports.users',
            'activities_report' => 'pdf.reports.activities'
        ];
        
        $template = $templateMap[$reportType] ?? 'pdf.reports.overview';
        
        // Prepare data based on report type
        switch ($reportType) {
            case 'overview_report':
                $totalPendaftaran = PendaftaranMagang::count();
                $menungguReview = PendaftaranMagang::where('status_permohonan', 'Pending')->count();
                $diterima = PendaftaranMagang::whereIn('status_permohonan', ['Disetujui', 'Diterima'])->count() + 
                           PendaftaranMagang::whereNull('status_permohonan')->count() + 
                           PendaftaranMagang::where('status_permohonan', '')->count();
                $ditolak = PendaftaranMagang::where('status_permohonan', 'Ditolak')->count();
                
                $viewData = [
                    'totalPendaftaran' => $totalPendaftaran,
                    'menungguReview' => $menungguReview,
                    'diterima' => $diterima,
                    'ditolak' => $ditolak,
                    'totalUsers' => $data['total_users'] ?? 0,
                    'activeUsers' => $data['active_users'] ?? 0,
                    'recentActivities' => AdminActivity::with('user')->latest()->limit(10)->get()
                ];
                break;
            case 'pendaftaran_report':
                $viewData = ['pendaftarans' => PendaftaranMagang::with('user')->latest()->get()];
                break;
            case 'users_report':
                $viewData = ['users' => User::with('role')->latest()->get()];
                break;
            case 'activities_report':
                $viewData = ['activities' => AdminActivity::with('admin')->latest()->limit(1000)->get()];
                break;
            default:
                $viewData = $data;
        }
        
        $pdf = PDF::loadView($template, $viewData);
        
        // Set paper orientation based on report type
        $orientation = in_array($reportType, ['pendaftaran_report', 'users_report', 'activities_report']) ? 'landscape' : 'portrait';
        $pdf->setPaper('A4', $orientation);
        
        $pdf->setOptions([
            'isPhpEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans'
        ]);
        
        return $pdf->download($filename . '.pdf');
    }

    // Helper methods untuk mendapatkan data
    private function getOverviewData($dateFrom, $dateTo)
    {
        return [
            'total_users' => User::count(),
            'new_users' => User::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'total_pendaftaran' => PendaftaranMagang::count(),
            'new_pendaftaran' => PendaftaranMagang::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            'pending_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Pending')->count(),
            'approved_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Diterima')->count(),
            'rejected_pendaftaran' => PendaftaranMagang::where('status_permohonan', 'Ditolak')->count(),
            'period_from' => $dateFrom,
            'period_to' => $dateTo,
        ];
    }

    private function getPendaftaranData($dateFrom, $dateTo)
    {
        return PendaftaranMagang::whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    private function getUserData($dateFrom, $dateTo)
    {
        return User::whereBetween('created_at', [$dateFrom, $dateTo])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    private function getActivityData($dateFrom, $dateTo)
    {
        if (class_exists(AdminActivity::class)) {
            return AdminActivity::with('admin')
                ->whereBetween('created_at', [$dateFrom, $dateTo])
                ->latest()
                ->get();
        }
        return collect();
    }

    // CSV Writers
    private function writeOverviewCSV($file, $data)
    {
        fputcsv($file, ['Laporan Overview - ' . date('Y-m-d H:i:s')]);
        fputcsv($file, ['Periode: ' . $data['period_from'] . ' s/d ' . $data['period_to']]);
        fputcsv($file, []);
        fputcsv($file, ['Metrik', 'Total', 'Baru (Periode)']);
        fputcsv($file, ['Total Users', $data['total_users'], $data['new_users']]);
        fputcsv($file, ['Total Pendaftaran', $data['total_pendaftaran'], $data['new_pendaftaran']]);
        fputcsv($file, ['Pending', $data['pending_pendaftaran'], '']);
        fputcsv($file, ['Diterima', $data['approved_pendaftaran'], '']);
        fputcsv($file, ['Ditolak', $data['rejected_pendaftaran'], '']);
    }

    private function writePendaftaranCSV($file, $data)
    {
        fputcsv($file, ['No', 'Nama', 'Email', 'Institusi', 'Status', 'Tanggal Daftar']);
        $no = 1;
        foreach ($data as $item) {
            fputcsv($file, [
                $no++,
                $item->nama_lengkap,
                $item->email,
                $item->institusi,
                $item->status_permohonan,
                $item->created_at->format('Y-m-d H:i:s')
            ]);
        }
    }

    private function writeUsersCSV($file, $data)
    {
        fputcsv($file, ['No', 'Nama', 'Email', 'Role', 'Status', 'Tanggal Daftar']);
        $no = 1;
        foreach ($data as $item) {
            fputcsv($file, [
                $no++,
                $item->name,
                $item->email,
                $item->role,
                $item->is_active ? 'Aktif' : 'Tidak Aktif',
                $item->created_at->format('Y-m-d H:i:s')
            ]);
        }
    }

    private function writeActivitiesCSV($file, $data)
    {
        fputcsv($file, ['No', 'Admin', 'Aktivitas', 'Deskripsi', 'Tanggal']);
        $no = 1;
        foreach ($data as $item) {
            fputcsv($file, [
                $no++,
                $item->admin->name ?? 'N/A',
                $item->action ?? 'N/A',
                $item->description ?? 'N/A',
                $item->created_at->format('Y-m-d H:i:s')
            ]);
        }
    }

    // Excel Writers
    private function writeOverviewExcel($data)
    {
        echo "<tr style='background-color: #4CAF50; color: white;'><th colspan='3'>Laporan Overview - " . date('Y-m-d H:i:s') . "</th></tr>";
        echo "<tr><td colspan='3'>Periode: " . $data['period_from'] . " s/d " . $data['period_to'] . "</td></tr>";
        echo "<tr><td></td></tr>";
        echo "<tr style='background-color: #f0f0f0; font-weight: bold;'><td>Metrik</td><td>Total</td><td>Baru (Periode)</td></tr>";
        echo "<tr><td>Total Users</td><td>" . $data['total_users'] . "</td><td>" . $data['new_users'] . "</td></tr>";
        echo "<tr><td>Total Pendaftaran</td><td>" . $data['total_pendaftaran'] . "</td><td>" . $data['new_pendaftaran'] . "</td></tr>";
        echo "<tr><td>Pending</td><td>" . $data['pending_pendaftaran'] . "</td><td></td></tr>";
        echo "<tr><td>Diterima</td><td>" . $data['approved_pendaftaran'] . "</td><td></td></tr>";
        echo "<tr><td>Ditolak</td><td>" . $data['rejected_pendaftaran'] . "</td><td></td></tr>";
    }

    private function writePendaftaranExcel($data)
    {
        echo "<tr style='background-color: #4CAF50; color: white;'><th>No</th><th>Nama</th><th>Email</th><th>Institusi</th><th>Status</th><th>Tanggal Daftar</th></tr>";
        $no = 1;
        foreach ($data as $item) {
            $statusColor = '';
            switch($item->status_permohonan) {
                case 'Diterima': $statusColor = 'background-color: #d4edda; color: #155724;'; break;
                case 'Ditolak': $statusColor = 'background-color: #f8d7da; color: #721c24;'; break;
                case 'Proses': $statusColor = 'background-color: #fff3cd; color: #856404;'; break;
                default: $statusColor = 'background-color: #e2e3e5; color: #383d41;'; break;
            }
            
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($item->nama_lengkap) . "</td>";
            echo "<td>" . htmlspecialchars($item->email) . "</td>";
            echo "<td>" . htmlspecialchars($item->institusi) . "</td>";
            echo "<td style='" . $statusColor . "'>" . htmlspecialchars($item->status_permohonan) . "</td>";
            echo "<td>" . $item->created_at->format('Y-m-d H:i:s') . "</td>";
            echo "</tr>";
        }
    }

    private function writeUsersExcel($data)
    {
        echo "<tr style='background-color: #4CAF50; color: white;'><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Tanggal Daftar</th></tr>";
        $no = 1;
        foreach ($data as $item) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($item->name) . "</td>";
            echo "<td>" . htmlspecialchars($item->email) . "</td>";
            echo "<td>" . htmlspecialchars($item->role) . "</td>";
            echo "<td>" . ($item->is_active ? 'Aktif' : 'Tidak Aktif') . "</td>";
            echo "<td>" . $item->created_at->format('Y-m-d H:i:s') . "</td>";
            echo "</tr>";
        }
    }

    private function writeActivitiesExcel($data)
    {
        echo "<tr style='background-color: #4CAF50; color: white;'><th>No</th><th>Admin</th><th>Aktivitas</th><th>Deskripsi</th><th>Tanggal</th></tr>";
        $no = 1;
        foreach ($data as $item) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($item->admin->name ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($item->action ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($item->description ?? 'N/A') . "</td>";
            echo "<td>" . $item->created_at->format('Y-m-d H:i:s') . "</td>";
            echo "</tr>";
        }
    }
}