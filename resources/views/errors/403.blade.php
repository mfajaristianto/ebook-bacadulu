<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: #111827;
            color: #f3f4f6;
        }
        .box {
            max-width: 520px;
            padding: 32px 28px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            background: rgba(17, 24, 39, 0.9);
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
        }
        h2 {
            margin-top: 0;
            color: #fca5a5;
        }
        p {
            margin: 0;
            line-height: 1.6;
            color: #d1d5db;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>403 · Akses Ditolak</h2>
        <p>{{ $message ?? 'Token tidak valid atau masa aktif e-book telah berakhir.' }}</p>
    </div>
</body>
</html>
