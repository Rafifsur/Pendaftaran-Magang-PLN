<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Activities</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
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
            font-size: 9px;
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
            font-size: 8px;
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
            padding: 6px 3px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
            border: 1px solid #1e40af;
        }
        
        .data-table td {
            padding: 4px 3px;
            font-size: 7px;
            border: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
        }
        
        .data-table tr:nth-child(even) {
            background: #f8fafc;
        }
        
        .action-badge {
            padding: 2px 4px;
            border-radius: 8px;
            font-size: 6px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
        }
        
        .action-create { background: #059669; }
        .action-update { background: #2563eb; }
        .action-delete { background: #dc2626; }
        .action-login { background: #7c3aed; }
        .action-logout { background: #64748b; }
        .action-view { background: #0891b2; }
        .action-download { background: #ea580c; }
        .action-export { background: #16a34a; }
        .action-default { background: #6b7280; }
        
        .description-cell {
            text-align: left !important;
            font-size: 7px;
            max-width: 200px;
            word-wrap: break-word;
        }
        
        .user-cell {
            text-align: left !important;
            font-weight: 600;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
        }
        
        @page {
            margin: 12mm;
            size: A4 landscape;
        }
        
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Log Aktivitas Sistem</h1>
        <div class="subtitle">PLN Nusantara Power - Audit Trail & System Activities</div>
    </div>
    
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Periode:</strong></td>
                <td>{{ now()->format('F Y') }}</td>
                <td><strong>Total Aktivitas:</strong></td>
                <td>{{ $activities->count() }} logs</td>
                <td><strong>Generated:</strong></td>
                <td>{{ now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="summary">
        <div class="summary-item">
            <span class="summary-number">{{ $activities->count() }}</span>
            <div class="summary-label">Total Aktivitas</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $activities->where('action', 'LIKE', '%login%')->count() }}</span>
            <div class="summary-label">Login Activities</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $activities->where('action', 'LIKE', '%create%')->count() }}</span>
            <div class="summary-label">Create Actions</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $activities->groupBy('user_id')->count() }}</span>
            <div class="summary-label">Unique Users</div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Aksi</th>
                <th style="width: 35%;">Deskripsi</th>
                <th style="width: 15%;">User</th>
                <th style="width: 12%;">IP Address</th>
                <th style="width: 15%;">Timestamp</th>
                <th style="width: 7%;">Browser</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $activity)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @php
                            $actionLower = strtolower($activity->action);
                            $badgeClass = 'action-default';
                            if (str_contains($actionLower, 'create')) $badgeClass = 'action-create';
                            elseif (str_contains($actionLower, 'update')) $badgeClass = 'action-update';
                            elseif (str_contains($actionLower, 'delete')) $badgeClass = 'action-delete';
                            elseif (str_contains($actionLower, 'login')) $badgeClass = 'action-login';
                            elseif (str_contains($actionLower, 'logout')) $badgeClass = 'action-logout';
                            elseif (str_contains($actionLower, 'view')) $badgeClass = 'action-view';
                            elseif (str_contains($actionLower, 'download')) $badgeClass = 'action-download';
                            elseif (str_contains($actionLower, 'export')) $badgeClass = 'action-export';
                        @endphp
                        <span class="action-badge {{ $badgeClass }}">
                            {{ $activity->action }}
                        </span>
                    </td>
                    <td class="description-cell">{{ Str::limit($activity->description, 80) }}</td>
                    <td class="user-cell">
                        @if($activity->admin)
                            {{ $activity->admin->name }}
                        @else
                            <span style="color: #94a3b8;">System</span>
                        @endif
                    </td>
                    <td>
                        @if($activity->ip_address)
                            {{ $activity->ip_address }}
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td>{{ $activity->created_at->format('d/m/Y H:i:s') }}</td>
                    <td>
                        @if($activity->user_agent)
                            @php
                                $browser = 'Other';
                                if (str_contains($activity->user_agent, 'Chrome')) $browser = 'Chrome';
                                elseif (str_contains($activity->user_agent, 'Firefox')) $browser = 'Firefox';
                                elseif (str_contains($activity->user_agent, 'Safari')) $browser = 'Safari';
                                elseif (str_contains($activity->user_agent, 'Edge')) $browser = 'Edge';
                            @endphp
                            {{ $browser }}
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                </tr>
                @if($loop->iteration % 35 == 0 && !$loop->last)
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 4%;">No</th>
                                <th style="width: 12%;">Aksi</th>
                                <th style="width: 35%;">Deskripsi</th>
                                <th style="width: 15%;">User</th>
                                <th style="width: 12%;">IP Address</th>
                                <th style="width: 15%;">Timestamp</th>
                                <th style="width: 7%;">Browser</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                        Tidak ada data aktivitas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <div>Generated on {{ now()->format('d F Y H:i:s') }} | PLN Nusantara Power - System Activity Logs</div>
    </div>
</body>
</html>