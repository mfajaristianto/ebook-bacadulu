<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal E-Book Saya</title>
    <style>
        :root {
            --bg: #0b1020;
            --bg-soft: #121b2d;
            --card: rgba(15, 23, 42, 0.8);
            --card-2: rgba(17, 24, 39, 0.9);
            --border: rgba(148, 163, 184, 0.18);
            --text: #e2e8f0;
            --muted: #a8b3c7;
            --primary: #8b5cf6;
            --primary-2: #3b82f6;
            --green: #34d399;
            --gold: #fbbf24;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #0f172a 0%, #111827 34%, #0b1020 100%);
        }
        .container {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 32px 0 50px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 18px 22px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid var(--border);
            border-radius: 18px;
            backdrop-filter: blur(10px);
            margin-bottom: 28px;
        }
        .brand {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }
        .user-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            font-weight: 700;
        }
        .logout {
            border: 1px solid rgba(148,163,184,0.18);
            background: transparent;
            color: var(--text);
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .hero {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 24px;
            margin-bottom: 28px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 26px;
        }
        .hero h1 {
            margin: 0 0 12px;
            font-size: clamp(2rem, 3vw, 3rem);
            line-height: 1.1;
        }
        .hero p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 22px;
        }
        .stat {
            padding: 16px 18px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border);
        }
        .stat strong {
            display: block;
            font-size: 1.6rem;
            margin-bottom: 6px;
        }
        .stat span {
            color: var(--muted);
            font-size: 0.85rem;
        }
        .summary {
            display: grid;
            gap: 16px;
        }
        .summary-box {
            padding: 22px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(139,92,246,.14), rgba(59,130,246,.14));
            border: 1px solid rgba(167, 139, 250, 0.25);
        }
        .summary-box h3 {
            margin: 0 0 12px;
        }
        .summary-box ul {
            margin: 0;
            padding-left: 18px;
            color: var(--muted);
            line-height: 1.8;
        }
        .library {
            margin-top: 28px;
        }
        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .section-head h2 {
            margin: 0;
            font-size: 1.4rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }
        .book-card {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.18s ease;
        }
        .book-card:hover {
            transform: translateY(-3px);
        }
        .cover {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
        }
        .book-body {
            padding: 20px;
        }
        .book-body h3 {
            margin: 0 0 8px;
            font-size: 1.15rem;
        }
        .meta {
            color: var(--muted);
            font-size: 0.85rem;
            margin-bottom: 14px;
        }
        .status {
            display: inline-flex;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(52, 211, 153, 0.14);
            color: #a7f3d0;
            border: 1px solid rgba(52, 211, 153, 0.25);
            font-size: 0.75rem;
            margin-bottom: 14px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .link-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 130px;
            padding: 10px 16px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: white;
            text-decoration: none;
            font-weight: 700;
        }
        .expired {
            color: var(--gold);
            font-size: 0.82rem;
        }
        @media (max-width: 760px) {
            .hero {
                grid-template-columns: 1fr;
            }
            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
            .user-wrap {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="topbar">
            <div class="brand">E-Book Premium</div>
            <div class="user-wrap">
                <div class="avatar">{{ strtoupper(substr($pembeli['nama'], 0, 1)) }}</div>
                <div>
                    <strong>{{ $pembeli['nama'] }}</strong><br>
                    <small style="color: var(--muted);">{{ $pembeli['email'] }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <section class="hero">
            <div class="card">
                <h1>Halo, {{ $pembeli['nama'] }}.</h1>
                <p>
                    Semua ebook yang Anda beli akan muncul di sini. Akses dibatasi sesuai token unik dan masa aktif pembelian Anda.
                </p>
                <div class="stats">
                    <div class="stat">
                        <strong>{{ count($ebooks) }}</strong>
                        <span>ebook aktif</span>
                    </div>
                    <div class="stat">
                        <strong>{{ 30 }}</strong>
                        <span>hari tersisa</span>
                    </div>
                </div>
            </div>

            <div class="summary">
                <div class="summary-box card">
                    <h3>Keamanan</h3>
                    <ul>
                        <li>Token unik per pembelian</li>
                        <li>Watermark personal saat membaca</li>
                        <li>Proteksi anti copy, anti save, anti print</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="library">
            <div class="section-head">
                <h2>Perpustakaan Saya</h2>
            </div>

            <div class="grid">
                @foreach ($ebooks as $ebook)
                    <article class="book-card">
                        <img class="cover" src="{{ $ebook['cover'] }}" alt="{{ $ebook['title'] }}">
                        <div class="book-body">
                            <h3>{{ $ebook['title'] }}</h3>
                            <div class="meta">Token: {{ $ebook['token'] }}</div>
                            <div class="status">Akses aktif</div>
                            <div class="actions">
                                <a class="link-btn" href="{{ route('reader.show', ['token' => $ebook['token']]) }}">Buka Buku</a>
                                <span class="expired">{{ $ebook['expired_date']->format('d M Y') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
</body>
</html>
