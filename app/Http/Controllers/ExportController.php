<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendaftaranMagang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class ExportController extends Controller
{
    /**
     * Export data pendaftaran ke CSV
     */
    public function exportCSV(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        // Get data dengan filter jika ada
        $query = PendaftaranMagang::query();
        
        // Apply filters dari request
        if ($request->filled('status')) {
            $query->where('status_permohonan', $request->status);
        }
        
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->tanggal_sampai);
        }

        $pendaftaran = $query->orderBy('tanggal_pengajuan', 'desc')->get();

        // Create CSV content
        $filename = 'data_pendaftaran_' . date('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pendaftaran) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM untuk Excel compatibility
            fprintf($file, "\xEF\xBB\xBF");
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Lengkap',
                'Email',
                'Nomor HP',
                'Institusi',
                'Jurusan',
                'Tanggal Masuk',
                'Tanggal Keluar',
                'Status Permohonan',
                'Tanggal Pengajuan',
                'Keterangan Admin'
            ]);

            // Data
            $no = 1;
            foreach ($pendaftaran as $item) {
                fputcsv($file, [
                    $no++,
                    $item->nama_lengkap,
                    $item->email,
                    $item->nomor_hp,
                    $item->institusi,
                    $item->jurusan,
                    $item->tanggal_masuk,
                    $item->tanggal_keluar,
                    $item->status_permohonan,
                    $item->tanggal_pengajuan,
                    $item->keterangan_admin
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export data pendaftaran ke Excel (format HTML yang bisa dibuka Excel)
     */
    public function exportExcel(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        // Get data dengan filter jika ada
        $query = PendaftaranMagang::query();
        
        if ($request->filled('status')) {
            $query->where('status_permohonan', $request->status);
        }
        
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->tanggal_sampai);
        }

        $pendaftaran = $query->orderBy('tanggal_pengajuan', 'desc')->get();

        $filename = 'data_pendaftaran_' . date('Y_m_d_H_i_s') . '.xls';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($pendaftaran) {
            echo "<table border='1'>";
            echo "<tr style='background-color: #4CAF50; color: white; font-weight: bold;'>";
            echo "<th>No</th>";
            echo "<th>Nama Lengkap</th>";
            echo "<th>Email</th>";
            echo "<th>Nomor HP</th>";
            echo "<th>Institusi</th>";
            echo "<th>Jurusan</th>";
            echo "<th>Tanggal Masuk</th>";
            echo "<th>Tanggal Keluar</th>";
            echo "<th>Status Permohonan</th>";
            echo "<th>Tanggal Pengajuan</th>";
            echo "<th>Keterangan Admin</th>";
            echo "</tr>";

            $no = 1;
            foreach ($pendaftaran as $item) {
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
                echo "<td>" . htmlspecialchars($item->nomor_hp) . "</td>";
                echo "<td>" . htmlspecialchars($item->institusi) . "</td>";
                echo "<td>" . htmlspecialchars($item->jurusan) . "</td>";
                echo "<td>" . ($item->tanggal_masuk ?? '-') . "</td>";
                echo "<td>" . ($item->tanggal_keluar ?? '-') . "</td>";
                echo "<td style='" . $statusColor . "'>" . htmlspecialchars($item->status_permohonan) . "</td>";
                echo "<td>" . $item->tanggal_pengajuan . "</td>";
                echo "<td>" . htmlspecialchars($item->keterangan_admin ?? '-') . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export data pendaftaran ke PDF
     */
    public function exportPDF(Request $request)
    {
        // Check authorization
        if (!in_array(Auth::user()->role, ['admin', 'superadmin'])) {
            abort(403, 'Unauthorized access');
        }

        // Get data dengan filter jika ada
        $query = PendaftaranMagang::with('user');
        
        $status = $request->get('status');
        if ($request->filled('status') && $status !== 'all') {
            $query->where('status_permohonan', $status);
        }
        
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_pengajuan', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_pengajuan', '<=', $request->tanggal_sampai);
        }

        $pendaftarans = $query->orderBy('tanggal_pengajuan', 'desc')->get();

        // Use PDF library (assuming dompdf is configured)
        $pdf = PDF::loadView('pdf.exports.pendaftaran', compact('pendaftarans', 'status'));
        $pdf->setPaper('A4', 'landscape');
        $pdf->setOptions([
            'isPhpEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans'
        ]);
        
        return $pdf->download('data-pendaftaran-magang-' . now()->format('Y-m-d-His') . '.pdf');
    }
}