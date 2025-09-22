<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Pengaduan</title>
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
            background-color: #27ae60;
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
            width: 80px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #27ae60;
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
            padding: 3px 8px;
            background-color: #3498db;
            color: white;
            border-radius: 3px;
            font-size: 12px;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Balasan Baru untuk Pengaduan Anda</h1>
    </div>

    <div class="content">
        <div class="card">
            <p>Halo {{ $pengaduan->user->name }},</p>
            <p>Pengaduan Anda telah mendapatkan balasan dari admin. Berikut detail pengaduan:</p>

            <p><span class="label">No. Pengaduan:</span> #{{ str_pad($pengaduan->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p><span class="label">Subjek:</span> {{ $pengaduan->subject }}</p>
            <p><span class="label">Status:</span> <span
                    class="status-badge">{{ ucfirst($pengaduan->status->name) }}</span></p>
            <p><span class="label">Tanggal:</span> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
        </div>

        <p>Silakan klik tombol di bawah ini untuk melihat balasan lengkap:</p>

        <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="btn">
            Lihat Balasan Pengaduan
        </a>

        <div class="footer">
            <p>Jika Anda tidak merasa melakukan pengaduan ini, silakan abaikan email ini.</p>
            <p>© {{ date('Y') }} Dinas Terkait. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</body>

</html>
