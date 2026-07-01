<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Overview - PLN Nusantara Power</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; font-weight: bold; }
        .metric { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PT PLN Nusantara Power</h2>
        <h3>Laporan Overview</h3>
        <p>Periode: {{ $data['period_from'] }} s/d {{ $data['period_to'] }}</p>
        <p>Tanggal Export: {{ date('d F Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Metrik</th>
                <th>Total</th>
                <th>Baru (Periode)</th>
            </tr>
        </thead>
        <tbody>
            <tr class="metric">
                <td>Total Users</td>
                <td>{{ number_format($data['total_users']) }}</td>
                <td>{{ number_format($data['new_users']) }}</td>
            </tr>
            <tr>
                <td>Total Pendaftaran</td>
                <td>{{ number_format($data['total_pendaftaran']) }}</td>
                <td>{{ number_format($data['new_pendaftaran']) }}</td>
            </tr>
            <tr class="metric">
                <td>Pending</td>
                <td>{{ number_format($data['pending_pendaftaran']) }}</td>
                <td>-</td>
            </tr>
            <tr>
                <td>Diterima</td>
                <td>{{ number_format($data['approved_pendaftaran']) }}</td>
                <td>-</td>
            </tr>
            <tr class="metric">
                <td>Ditolak</td>
                <td>{{ number_format($data['rejected_pendaftaran']) }}</td>
                <td>-</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak oleh: {{ Auth::user()->name ?? 'Admin' }}</p>
    </div>
</body>
</html>