<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Users</title>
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
        
        .role-badge {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
        }
        
        .role-admin { background: #dc2626; }
        .role-superadmin { background: #7c2d12; }
        .role-user { background: #059669; }
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-verified { background: #d1fae5; color: #065f46; }
        .status-unverified { background: #fef3c7; color: #92400e; }
        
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
        <h1>Laporan Data Pengguna Sistem</h1>
        <div class="subtitle">PLN Nusantara Power - Manajemen Pengguna</div>
    </div>
    
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Periode:</strong></td>
                <td>{{ now()->format('F Y') }}</td>
                <td><strong>Total Pengguna:</strong></td>
                <td>{{ $users->count() }} users</td>
                <td><strong>Generated:</strong></td>
                <td>{{ now()->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="summary">
        <div class="summary-item">
            <span class="summary-number">{{ $users->count() }}</span>
            <div class="summary-label">Total Pengguna</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $users->whereNotNull('email_verified_at')->count() }}</span>
            <div class="summary-label">Terverifikasi</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $users->whereNull('email_verified_at')->count() }}</span>
            <div class="summary-label">Belum Verifikasi</div>
        </div>
        <div class="summary-item">
            <span class="summary-number">{{ $users->whereNotNull('last_login_at')->count() }}</span>
            <div class="summary-label">Pernah Login</div>
        </div>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama Lengkap</th>
                <th style="width: 22%;">Email</th>
                <th style="width: 10%;">Role</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 12%;">Tgl Daftar</th>
                <th style="width: 16%;">Last Login</th>
                <th style="width: 5%;">Aktif</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align: left;">{{ $user->name }}</td>
                    <td style="text-align: left;">{{ $user->email }}</td>
                    <td>
                        @php
                            $roleName = $user->role->name ?? 'user';
                            $roleClass = 'role-' . strtolower($roleName);
                        @endphp
                        <span class="role-badge {{ $roleClass }}">
                            {{ ucfirst($roleName) }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge {{ $user->email_verified_at ? 'status-verified' : 'status-unverified' }}">
                            {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        @if($user->last_login_at)
                            {{ $user->last_login_at->format('d/m/Y H:i') }}
                        @else
                            <span style="color: #94a3b8;">Never</span>
                        @endif
                    </td>
                    <td>
                        @if($user->last_login_at && $user->last_login_at->gt(now()->subDays(7)))
                            <span style="color: #059669;">●</span>
                        @else
                            <span style="color: #dc2626;">●</span>
                        @endif
                    </td>
                </tr>
                @if($loop->iteration % 25 == 0 && !$loop->last)
                    </tbody>
                    </table>
                    <div class="page-break"></div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 20%;">Nama Lengkap</th>
                                <th style="width: 22%;">Email</th>
                                <th style="width: 10%;">Role</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 12%;">Tgl Daftar</th>
                                <th style="width: 16%;">Last Login</th>
                                <th style="width: 5%;">Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #94a3b8; padding: 20px;">
                        Tidak ada data pengguna
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <div>Dicetak pada {{ now()->format('d F Y H:i:s') }} | PLN Nusantara Power - Sistem Manajemen Pengguna</div>
    </div>
</body>
</html>