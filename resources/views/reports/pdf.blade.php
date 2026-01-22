<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan SO Asset</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; }
        .section { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 6px; }
        .ttd { margin-top: 60px; width: 100%; }
        .ttd td { border: none; text-align: center; }
    </style>
</head>
<body>

<div class="title">
    LAPORAN HASIL STOCK OPNAME ASSET
</div>

<div class="section">
    Yang bertanda tangan di bawah ini:
    <table>
        <tr>
            <td width="30%">Nama</td>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <td>Position</td>
            <td>{{ $user->position ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tanggal SO</td>
            <td>{{ \Carbon\Carbon::parse($report->so_date)->format('d M Y') }}</td>
        </tr>
    </table>
</div>

<div class="section">
    Telah dilakukan Stock Opname Asset dengan hasil sebagai berikut:
    <table>
        <tr>
            <th>Total Asset</th>
            <th>Terscan</th>
            <th>Baik</th>
            <th>Perbaikan</th>
            <th>Rusak</th>
        </tr>
        <tr>
            <td>{{ $report->total_asset }}</td>
            <td>{{ $report->total_scanned }}</td>
            <td>{{ $report->total_good }}</td>
            <td>{{ $report->total_repair }}</td>
            <td>{{ $report->total_broken }}</td>
        </tr>
    </table>
</div>

<table class="ttd">
    <tr>
        <td>
            Mengetahui,<br><br><br><br>
            ( ____________________ )
        </td>
        <td>
            Petugas SO,<br><br><br><br>
            ( {{ $user->name }} )
        </td>
    </tr>
</table>

</body>
</html>
