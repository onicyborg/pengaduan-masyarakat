<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Baru</title>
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
            background-color: #2c3e50;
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
            background-color: #3498db;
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
    </style>
</head>

<body>
    <div class="header">
        <h1>Pengaduan Baru Diterima</h1>
    </div>

    <div class="content">
        <div class="card">
            <p>Halo Admin,</p>
            <p>Sebuah pengaduan baru telah diajukan melalui sistem. Berikut detail pengaduan:</p>

            <p><span class="label">Dari:</span> {{ $pengaduan->user->name }}</p>
            <p><span class="label">Tanggal:</span> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
            <p><span class="label">Subjek:</span> {{ $pengaduan->subject }}</p>
            <p><span class="label">Isi:</span></p>
            <div style="background-color: #f5f5f5; padding: 10px; border-radius: 3px; margin-top: 5px;">
                {{ $pengaduan->body }}
            </div>
        </div>

        <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="btn">
            Lihat Detail Pengaduan
        </a>

        <div class="footer">
            <p>Email ini dikirim secara otomatis oleh Sistem Pengaduan Masyarakat.</p>
            <p>© {{ date('Y') }} Dinas Terkait. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</body>

</html>
