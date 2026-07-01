<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pendaftaran Magang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { width: 60px; height: 60px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #4CAF50; color: white; font-weight: bold; }
        .status-diterima { background-color: #d4edda; color: #155724; }
        .status-ditolak { background-color: #f8d7da; color: #721c24; }
        .status-proses { background-color: #fff3cd; color: #856404; }
        .status-pending { background-color: #e2e3e5; color: #383d41; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PT PLN Nusantara Power</h2>
        <h3>Laporan Data Pendaftaran Magang</h3>
        <p>Tanggal Export: {{ date('d F Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Institusi</th>
                <th>Jurusan</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Keluar</th>
                <th>Status</th>
                <th>Tanggal Pengajuan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftaran as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->nomor_hp }}</td>
                <td>{{ $item->institusi }}</td>
                <td>{{ $item->jurusan }}</td>
                <td>{{ $item->tanggal_masuk ?? '-' }}</td>
                <td>{{ $item->tanggal_keluar ?? '-' }}</td>
                <td class="status-{{ strtolower($item->status_permohonan) }}">{{ $item->status_permohonan }}</td>
                <td>{{ $item->tanggal_pengajuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Data: {{ count($pendaftaran) }} pendaftaran</p>
        <p>Dicetak oleh: {{ Auth::user()->name ?? 'Admin' }}</p>
    </div>
</body>
</html>