<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pendaftaran Magang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            line-height: 1.2;
            color: #333;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #2563eb;
        }
        
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 4px;
        }
        
        .header .subtitle {
            font-size: 10px;
            color: #64748b;
        }
        
        .report-info {
            background: #f8fafc;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
        }
        
        .report-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-info td {
            padding: 2px 4px;
            font-size: 8px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .data-table th {
            background: #1e40af;
            color: white;
            padding: 6px 3px;
            font-size: 7px;
            font-weight: bold;
            text-align: center;
            border: 1px solid #1e40af;
        }
        
        .data-table td {
            padding: 4px 2px;
            font-size: 6px;
            border: 1px solid #d1d5db;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }
        
        .data-table tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .status-badge {
            padding: 1px 4px;
            border-radius: 8px;
            font-size: 5px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
            display: inline-block;
        }
        
        .status-pending { background: #f59e0b; }
        .status-approved { background: #10b981; }
        .status-rejected { background: #ef4444; }
        .status-review { background: #3b82f6; }
        .status-disetujui { background: #10b981; }
        .status-ditolak { background: #ef4444; }
        .status-diproses { background: #3b82f6; }
        
        .text-left {
            text-align: left !important;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 7px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 8px;
        }
        
        @page {
            margin: 10mm;
            size: A4 landscape;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Export Data Pendaftaran Magang</h1>
        <div class="subtitle">PLN Nusantara Power - Sistem Manajemen Magang</div>
    </div>
    
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Tanggal Export:</strong></td>
                <td>{{ now()->format('d F Y H:i:s') }}</td>
                <td><strong>Total Data:</strong></td>
                <td>{{ $pendaftarans->count() }} pendaftaran</td>
                @if(isset($status) && $status !== 'all')
                    <td><strong>Filter Status:</strong></td>
                    <td>{{ ucfirst($status) }}</td>
                @endif
            </tr>
        </table>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;">No</th>
                <th style="width: 15%;">Nama Lengkap</th>
                <th style="width: 18%;">Email</th>
                <th style="width: 10%;">No HP</th>
                <th style="width: 18%;">Institusi</th>
                <th style="width: 12%;">Jurusan</th>
                <th style="width: 6%;">Tgl Masuk</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 10%;">Tgl Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $pendaftaran)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-left">{{ $pendaftaran->nama_lengkap ?? 'N/A' }}</td>
                    <td class="text-left">{{ $pendaftaran->email ?? 'N/A' }}</td>
                    <td>{{ $pendaftaran->nomor_hp ?? '-' }}</td>
                    <td class="text-left">{{ $pendaftaran->institusi ?? '-' }}</td>
                    <td class="text-left">{{ $pendaftaran->jurusan ?? '-' }}</td>
                    <td>{{ $pendaftaran->tanggal_masuk ? \Carbon\Carbon::parse($pendaftaran->tanggal_masuk)->format('d/m/Y') : '-' }}</td>
                    <td>
                        @php
                            $status = $pendaftaran->status_permohonan ?? 'Diterima';
                            $statusLower = strtolower($status);
                            $statusClass = match($statusLower) {
                                'pending' => 'status-pending',
                                'disetujui', 'diterima' => 'status-approved',
                                'ditolak' => 'status-rejected',
                                default => 'status-approved'
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            {{ strtoupper($status === '' || is_null($status) ? 'DITERIMA' : $status) }}
                        </span>
                    </td>
                    <td>{{ $pendaftaran->created_at->format('d/m/Y') }}</td>
                </tr>
                
                @if($loop->iteration % 40 == 0 && !$loop->last)
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 3%;">No</th>
                                <th style="width: 15%;">Nama Lengkap</th>
                                <th style="width: 18%;">Email</th>
                                <th style="width: 10%;">No HP</th>
                                <th style="width: 18%;">Universitas</th>
                                <th style="width: 12%;">Jurusan</th>
                                <th style="width: 6%;">Semester</th>
                                <th style="width: 8%;">Status</th>
                                <th style="width: 10%;">Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; color: #9ca3af; padding: 20px; font-size: 8px;">
                        Tidak ada data pendaftaran yang ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <div>Export dihasilkan pada {{ now()->format('d F Y H:i:s') }} | PLN Nusantara Power - Sistem Manajemen Magang</div>
    </div>
</body>
</html>