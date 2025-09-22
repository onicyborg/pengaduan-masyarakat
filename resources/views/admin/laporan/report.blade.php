<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengaduan Masyarakat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #2c3e50;
        }

        .header h3 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .header p {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .report-title {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 0.85em;
        }

        table thead {
            background-color: #2c3e50;
            color: white;
        }

        table th {
            padding: 10px;
            text-align: left;
            font-weight: 500;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
            font-size: 0.8em;
            color: #7f8c8d;
        }

        .status-pending {
            color: #e67e22;
            font-weight: 500;
        }

        .status-processed {
            color: #3498db;
            font-weight: 500;
        }

        .status-completed {
            color: #2ecc71;
            font-weight: 500;
        }
    </style>
</head>

<body onload="window.print(); setTimeout(window.close, 100);">
    <div class="container-fluid">
        <div class="header">
            <h3>LAPORAN PENGADUAN MASYARAKAT</h3>
            <p>
                @if ($startDate && $endDate)
                    Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} hingga
                    {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
                @else
                    Seluruh Periode
                @endif
            </p>
            <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }}</p>
        </div>

        <div class="report-info mb-4">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Total Pengaduan:</strong> {{ $pengaduans->count() }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <p><strong>Halaman:</strong> 1 dari 1</p>
                </div>
            </div>
        </div>

        <table class="table-report">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Subjek</th>
                    <th width="30%">Isi Pengaduan</th>
                    <th width="15%">Pengadu</th>
                    <th width="10%">Status</th>
                    <th width="15%">Tanggal Dibuat</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengaduans as $pengaduan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pengaduan->subject }}</td>
                        <td>{{ Str::limit($pengaduan->body, 100) }}</td>
                        <td>{{ $pengaduan->user->name }}</td>
                        <td class="status-{{ strtolower($pengaduan->status->name) }}">
                            {{ $pengaduan->status->name }}
                        </td>
                        <td>{{ $pengaduan->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Laporan ini dibuat secara otomatis oleh Sistem Pengaduan Masyarakat</p>
            <p>&copy; {{ date('Y') }} Dinas Terkait. Hak Cipta Dilindungi.</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
                setTimeout(window.close, 100);
            }, 200);
        };
    </script>
</body>

</html>
