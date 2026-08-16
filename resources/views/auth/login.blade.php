<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Portal E-Book</title>
    <style>
        :root {
            --bg: #0f172a;
            --panel: rgba(15, 23, 42, 0.72);
            --panel-border: rgba(148, 163, 184, 0.2);
            --primary: #8b5cf6;
            --primary-strong: #7c3aed;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --danger: #f87171;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #1e293b, var(--bg) 42%);
            color: var(--text);
            padding: 24px;
        }
        .shell {
            width: min(100%, 980px);
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            background: rgba(15, 23, 42, 0.76);
            border: 1px solid var(--panel-border);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(15, 23, 42, 0.4);
        }
        .hero {
            position: relative;
            padding: 52px 42px;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.18), rgba(59, 130, 246, 0.12));
        }
        .badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            background: rgba(139, 92, 246, 0.18);
            color: #ddd6fe;
            border: 1px solid rgba(196, 181, 253, 0.3);
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .hero h1 {
            margin: 18px 0 12px;
            font-size: clamp(2.1rem, 4vw, 3.5rem);
            line-height: 1.04;
        }
        .hero p {
            margin: 0;
            max-width: 520px;
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.7;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 28px 0 0;
            display: grid;
            gap: 14px;
        }
        .feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dbeafe;
            font-size: 0.97rem;
        }
        .dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a78bfa, #60a5fa);
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.8);
        }
        .panel {
            padding: 42px 32px;
            background: rgba(15, 23, 42, 0.8);
            border-left: 1px solid rgba(148, 163, 184, 0.18);
        }
        .card {
            background: rgba(15, 23, 42, 0.78);
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 20px;
            padding: 26px 22px;
        }
        .card h2 {
            margin: 0 0 14px;
            font-size: 1.7rem;
        }
        .muted {
            color: var(--muted);
            margin: 0 0 20px;
            font-size: 0.92rem;
        }
        form {
            display: grid;
            gap: 16px;
        }
        label {
            display: grid;
            gap: 8px;
            font-size: 0.9rem;
            color: #cbd5e1;
        }
        input {
            width: 100%;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: rgba(15, 23, 42, 0.7);
            color: var(--text);
            border-radius: 12px;
            padding: 14px 14px;
            font-size: 1rem;
        }
        input:focus {
            outline: 2px solid rgba(168, 85, 247, 0.6);
            border-color: transparent;
        }
        button {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 14px 18px;
            background: linear-gradient(135deg, var(--primary), var(--primary-strong));
            color: white;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
        }
        .error {
            margin-top: 4px;
            color: var(--danger);
            font-size: 0.83rem;
            min-height: 16px;
        }
        .demo {
            display: grid;
            gap: 8px;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            color: var(--muted);
            font-size: 0.83rem;
        }
        @media (max-width: 760px) {
            .shell {
                grid-template-columns: 1fr;
            }
            .hero {
                padding: 32px 24px;
            }
            .panel {
                padding: 24px 18px;
                border-left: 0;
                border-top: 1px solid rgba(148, 163, 184, 0.18);
            }
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="hero">
            <div class="badge">Reader Protection</div>
            <h1>Library digital yang aman dan premium.</h1>
            <p>
                Akses e-book hanya untuk pembeli yang valid, dengan masa aktif, watermark personal, dan tampilan reader yang nyaman di desktop atau ponsel.
            </p>

            <ul class="feature-list">
                <li><span class="dot"></span> Login pembeli otomatis ke portal buku yang sudah dibeli</li>
                <li><span class="dot"></span> Token dan expired date diproteksi secara backend</li>
                <li><span class="dot"></span> Reader tetap aman dari klik kanan, copy, screenshot, dan shortcut browser</li>
            </ul>
        </section>

        <aside class="panel">
            <div class="card">
                <h2>Masuk</h2>
                <p class="muted">Gunakan akun pembeli untuk melihat ebook yang telah dibeli.</p>

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email', 'budi@email.com') }}" required>
                    </label>
                    <label>
                        Password
                        <input type="password" name="password" value="demo123" required>
                    </label>

                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <button type="submit">Masuk ke Portal</button>
                </form>

                <div class="demo">
                    <span>Demo akun:</span>
                    <strong>budi@email.com</strong>
                    <span>Password: demo123</span>
                </div>
            </div>
        </aside>
    </div>
</body>
</html>
