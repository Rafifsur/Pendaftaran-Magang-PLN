<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pendaftaran</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #333;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #2563eb;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .header .subtitle {
            font-size: 11px;
            color: #64748b;
        }
        
        .report-info {
            background: #f8fafc;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        
        .report-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-info td {
            padding: 3px 6px;
            font-size: 10px;
        }
        
        .summary {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        
        .summary-item {
            display: table-cell;
            width: 25%;
            padding: 10px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background: #f1f5f9;
        }
        
        .summary-number {
            font-size: 14px;
            font-weight: bold;
            color: #1e40af;
            display: block;
        }
        
        .summary-label {
            font-size: 9px;
            color: #64748b;
            margin-top: 3px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .data-table th {
            background: #1e40af;
            color: white;
            padding: 8px 4px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            border: 1px solid #1e40af;
        }
        
        .data-table td {
            padding: 6px 4px;
            font-size: 8px;
            border: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
        }
        
        .data-table tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .data-table tr:hover {
            background: #f1f5f9;
        }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
        }
        
        .status-pending { background: #f59e0b; }
        .status-approved { background: #10b981; }
        .status-rejected { background: #ef4444; }
        .status-review { background: #3b82f6; }
        .status-disetujui { background: #10b981; }
        .status-ditolak { background: #ef4444; }
        .status-diproses { background: #3b82f6; }
        .status-diterima { background: #10b981; }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
        }
        
        @page {
            margin: 15mm;
            size: A4 landscape;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Data Pendaftaran Magang</h1>
        <div class="subtitle">PLN Nusantara Power - Sistem Manajemen Magang</div>
    </div>
    
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Periode:</strong></td>
                <td>{{ now()->format('F Y') }}</td>
                <td><strong>Total Data:</strong></td>
                <td>{{ $pendaftarans->count() }} pendaftaran</td>
                <td><strong>Generated:</strong></td>
                <td>{{ now()->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="summary">
        <div class="summary-item">
            <span class="summary-number">{{ $pendaftarans->count() }}</span>
            <div class="summary-label">Total Pendaftaran</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $pendaftarans->where('status_permohonan', 'Pending')->count() }}</span>
            <div class="summary-label">Menunggu Review</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $pendaftarans->whereIn('status_permohonan', ['Disetujui', 'Diterima'])->count() + $pendaftarans->whereNull('status_permohonan')->count() + $pendaftarans->where('status_permohonan', '')->count() }}</span>
            <div class="summary-label">Diterima</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $pendaftarans->where('status_permohonan', 'Ditolak')->count() }}</span>
            <div class="summary-label">Ditolak</div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 18%;">Nama Lengkap</th>
                <th style="width: 20%;">Email</th>
                <th style="width: 20%;">Institusi</th>
                <th style="width: 15%;">Jurusan</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 12%;">Tgl Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $pendaftaran)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: left;">{{ $pendaftaran->nama_lengkap ?? 'N/A' }}</td>
                    <td style="text-align: left;">{{ $pendaftaran->email ?? 'N/A' }}</td>
                    <td style="text-align: left;">{{ $pendaftaran->institusi ?? '-' }}</td>
                    <td style="text-align: left;">{{ $pendaftaran->jurusan ?? '-' }}</td>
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
                @if($loop->iteration % 30 == 0 && !$loop->last)
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 18%;">Nama Lengkap</th>
                                <th style="width: 20%;">Email</th>
                                <th style="width: 20%;">Universitas</th>
                                <th style="width: 15%;">Jurusan</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 12%;">Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                        Tidak ada data pendaftaran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <div>Dicetak pada {{ now()->format('d F Y H:i:s') }} | PLN Nusantara Power - Sistem Manajemen Magang</div>
    </div>
</body>
</html>