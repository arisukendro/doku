<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <style>
        :root {
            --bg1: #f5f7fb;
            --bg2: #eef5ff;
            --card: #ffffff;
            --border: #d9e2ef;
            --text: #18314f;
            --muted: #5f6f85;
            --primary: #1f5f92;
            --primary2: #2e7fbc;
            --danger: #c62828;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(46, 127, 188, .12), transparent 30%),
                radial-gradient(circle at bottom right, rgba(34, 197, 94, .10), transparent 28%),
                linear-gradient(180deg, var(--bg1), var(--bg2));
            color: var(--text);
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }
        .wrap {
            width: min(760px, 100%);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .10);
            overflow: hidden;
        }
        .hero {
            padding: 1.5rem 1.6rem 1rem;
            background: linear-gradient(135deg, rgba(31, 95, 146, .08), rgba(46, 127, 188, .04));
            border-bottom: 1px solid var(--border);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .35rem .7rem;
            border-radius: 999px;
            background: rgba(198, 40, 40, .08);
            color: var(--danger);
            font-size: .84rem;
            font-weight: 700;
            margin-bottom: .75rem;
        }
        h1 {
            margin: 0;
            font-size: 1.85rem;
            line-height: 1.2;
            color: var(--text);
        }
        .subtitle {
            margin-top: .55rem;
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.6;
        }
        .body {
            padding: 1.25rem 1.6rem 1.5rem;
        }
        .message {
            background: #f8fbff;
            border: 1px solid #dce8f5;
            border-radius: 14px;
            padding: 1rem 1.05rem;
            color: #27405c;
            line-height: 1.7;
            white-space: pre-line;
        }
        .note {
            margin-top: .85rem;
            color: var(--muted);
            font-size: .94rem;
        }
        .actions {
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
            margin-top: 1.25rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .82rem 1rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid transparent;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary2));
            color: #fff;
            box-shadow: 0 10px 18px rgba(31, 95, 146, .18);
        }
        .btn-secondary {
            background: #fff;
            border-color: var(--border);
            color: var(--text);
        }
        @media (max-width: 576px) {
            .hero, .body { padding-left: 1.1rem; padding-right: 1.1rem; }
            h1 { font-size: 1.5rem; }
            .actions { flex-direction: column; }
            .btn { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="hero">
            <div class="badge">403 · Akses Ditolak</div>
            <h1>Sesi atau token Anda tidak valid.</h1>
            <div class="subtitle">
                Biasanya ini terjadi karena sesi login sudah habis, atau Anda membuka halaman lama lalu mencoba mengirim form dengan token keamanan yang sudah kedaluwarsa.
            </div>
        </div>
        <div class="body">
            <div class="message">
                <?= esc($message ?? 'Permintaan tidak dapat diproses.') ?>
            </div>
            <div class="note">
                Silakan login ulang, lalu muat kembali halaman sebelumnya sebelum mencoba lagi.
            </div>
            <div class="actions">
                <a class="btn btn-primary" href="<?= site_url('auth/login') ?>">Login Ulang</a>
                <a class="btn btn-secondary" href="<?= site_url('auth/login') ?>">Buka Halaman Login</a>
            </div>
        </div>
    </div>
</body>
</html>
