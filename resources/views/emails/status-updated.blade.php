<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengaduan Diperbarui</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #e67e22;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .header h1 {
            color: #fff;
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 25px;
            background-color: #f9f9f9;
            border-radius: 0 0 5px 5px;
            border: 1px solid #e0e0e0;
            border-top: none;
        }

        .card {
            background-color: #fff;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .label {
            font-weight: 600;
            color: #2c3e50;
            display: inline-block;
            width: 120px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #e67e22;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            margin-top: 15px;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #7f8c8d;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            background-color: #f39c12;
            color: white;
            border-radius: 3px;
            font-weight: 500;
            text-transform: capitalize;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Status Pengaduan Diperbarui</h1>
    </div>

    <div class="content">
        <div class="card">
            <p>Halo {{ $pengaduan->user->name }},</p>
            <p>Status pengaduan Anda telah diperbarui. Berikut detail terbaru:</p>

            <p><span class="label">No. Pengaduan:</span> #{{ str_pad($pengaduan->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><span class="label">Subjek:</span> {{ $pengaduan->subject }}</p>
            <p><span class="label">Status Baru:</span> <span class="status-badge">{{ $pengaduan->status->name }}</span>
            </p>
            <p><span class="label">Tanggal Update:</span> {{ now()->format('d M Y H:i') }}</p>
        </div>

        <p>Anda dapat melihat detail lengkap pengaduan dengan mengklik tombol di bawah:</p>

        <a href="{{ route('user.pengaduan.show', $pengaduan->id) }}" class="btn">
            Lihat Status Pengaduan
        </a>

        <div class="footer">
            <p>Jika Anda tidak merasa melakukan pengaduan ini, silakan abaikan email ini.</p>
            <p>© {{ date('Y') }} Dinas Terkait. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</body>

</html>
