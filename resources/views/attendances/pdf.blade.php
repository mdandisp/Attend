<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #1e3a8a;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .status {
            padding: 3px 8px;
            border-radius: 12px;
            color: black;
            font-weight: bold;
        }

        .hadir {}
        .izin  {}
        .sakit {}
        .alpha {}

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <h3>Laporan Presensi</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $att)
                @php
                    $statusClass = strtolower($att->status);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align:left;">{{ $att->user->name }}</td>
                    <td>{{ $att->date }}</td>
                    <td>{{ $att->check_in ?? '-' }}</td>
                    <td>{{ $att->check_out ?? '-' }}</td>
                    <td>
                        <span class="status {{ $statusClass }}">
                            {{ $att->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ now()->format('d-m-Y') }}
    </footer>
</body>
</html>
