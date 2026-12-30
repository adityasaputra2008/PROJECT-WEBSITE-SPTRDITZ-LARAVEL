<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Gangguan Server | SPTRDITZ COLLECTION</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Instrument Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 50% 24%, rgba(229, 36, 59, 0.16), transparent 54%),
                linear-gradient(160deg, #0b0d13 0%, #050608 100%);
            color: #f4f6fa;
        }
        .err-card {
            width: 100%;
            max-width: 560px;
            padding: clamp(32px, 5vw, 52px);
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.13);
            background: linear-gradient(155deg, rgba(19, 22, 30, 0.9), rgba(8, 9, 13, 0.96));
            box-shadow: 0 32px 84px rgba(0, 0, 0, 0.75);
            text-align: center;
        }
        .err-logo {
            width: 68px;
            height: auto;
            margin: 0 auto 20px;
            display: block;
            filter: drop-shadow(0 12px 24px rgba(229, 36, 59, 0.35));
        }
        .err-kicker {
            margin: 0 0 10px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #ff9c9c;
        }
        .err-code {
            margin: 0;
            font-size: clamp(68px, 14vw, 112px);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -0.05em;
            background: linear-gradient(180deg, #ffffff 15%, #a17a80 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .err-title {
            margin: 16px 0 10px;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }
        .err-desc {
            margin: 0 0 28px;
            font-size: 13px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.68);
        }
        .err-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 22px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .err-btn--primary {
            background: #ffffff;
            color: #090a0d;
            border: 1px solid #ffffff;
        }
        .err-btn--primary:hover {
            background: #dce9ff;
            transform: translateY(-1px);
        }
        .err-btn--secondary {
            background: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.24);
        }
        .err-btn--secondary:hover {
            background: rgba(255, 255, 255, 0.08);
        }
    </style>
</head>
<body>
    <main class="err-card">
        <img class="err-logo" src="/assets/brand/logo-sptrditz.svg" alt="SPTRDITZ Emblem">
        <p class="err-kicker">SPTRDITZ COLLECTION • SYSTEM INTERRUPT</p>
        <h1 class="err-code">500</h1>
        <h2 class="err-title">Terjadi Gangguan Sementara</h2>
        <p class="err-desc">
            Server sedang mengalami kendala teknis. Tim kami sedang menanganinya — silakan muat ulang halaman atau kembali ke beranda.
        </p>
        <div class="err-actions">
            <button type="button" onclick="window.location.reload()" class="err-btn err-btn--primary">Muat Ulang</button>
            <a href="/" class="err-btn err-btn--secondary">Kembali ke Home</a>
        </div>
    </main>
</body>
</html>