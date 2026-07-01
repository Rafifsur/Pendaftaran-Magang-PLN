<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Overview</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #2563eb;
        }
        
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        
        .header .subtitle {
            font-size: 12px;
            color: #64748b;
        }
        
        .report-info {
            background: #f8fafc;
            padding: 15px;
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
        }
        
        .report-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-info td {
            padding: 4px 8px;
            font-size: 11px;
        }
        
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section h2 {
            font-size: 16px;
            color: #1e40af;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .stats-item {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .stats-number {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            display: block;
        }
        
        .stats-label {
            font-size: 10px;
            color: #64748b;
            margin-top: 5px;
        }
        
        .activity-list {
            border: 1px solid #e2e8f0;
        }
        
        .activity-item {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
            background: #fff;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item:nth-child(even) {
            background: #f8fafc;
        }
        
        .activity-action {
            font-weight: bold;
            color: #1e40af;
            font-size: 11px;
        }
        
        .activity-time {
            color: #64748b;
            font-size: 10px;
            float: right;
        }
        
        .activity-desc {
            color: #475569;
            font-size: 10px;
            margin-top: 4px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
        
        @page {
            margin: 20mm;
            size: A4;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Overview Sistem</h1>
        <div class="subtitle">PLN Nusantara Power - Manajemen Magang</div>
    </div>
    
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Tanggal Laporan:</strong></td>
                <td>{{ now()->format('d F Y') }}</td>
                <td><strong>Waktu Generate:</strong></td>
                <td>{{ now()->format('H:i:s') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="section">
        <h2>📊 Statistik Pendaftaran</h2>
        <div class="stats-grid">
            <div class="stats-item">
                <span class="stats-number">{{ $totalPendaftaran ?? 0 }}</span>
                <div class="stats-label">Total Pendaftaran</div>
            </div>
            <div class="stats-item">
                <span class="stats-number">{{ $menungguReview ?? 0 }}</span>
                <div class="stats-label">Menunggu Review</div>
            </div>
            <div class="stats-item">
                <span class="stats-number">{{ $diterima ?? 0 }}</span>
                <div class="stats-label">Diterima</div>
            </div>
            <div class="stats-item">
                <span class="stats-number">{{ $ditolak ?? 0 }}</span>
                <div class="stats-label">Ditolak</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>👥 Statistik Pengguna</h2>
        <div class="stats-grid">
            <div class="stats-item">
                <span class="stats-number">{{ $totalUsers ?? 0 }}</span>
                <div class="stats-label">Total Pengguna</div>
            </div>
            <div class="stats-item">
                <span class="stats-number">{{ $activeUsers ?? 0 }}</span>
                <div class="stats-label">Pengguna Aktif</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <h2>🔄 Aktivitas Terbaru</h2>
        <div class="activity-list">
            @forelse($recentActivities ?? [] as $activity)
                <div class="activity-item">
                    <div class="activity-action">{{ $activity->action }}</div>
                    <div class="activity-time">{{ $activity->created_at->format('d M Y H:i') }}</div>
                    <div style="clear: both;"></div>
                    <div class="activity-desc">{{ $activity->description }}</div>
                </div>
            @empty
                <div class="activity-item">
                    <div style="text-align: center; color: #94a3b8;">Tidak ada aktivitas terbaru</div>
                </div>
            @endforelse
        </div>
    </div>
    
    <div class="footer">
        <div>Generated on {{ now()->format('d F Y H:i:s') }} | PLN Nusantara Power</div>
    </div>
</body>
</html>