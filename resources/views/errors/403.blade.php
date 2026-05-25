<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak — PsikoTest HR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: rgba(30,41,59,0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 60px 48px;
            max-width: 480px;
            width: 100%;
            text-align: center;
        }
        .error-code {
            font-size: 80px;
            font-weight: 800;
            background: linear-gradient(135deg, #EF4444, #F59E0B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
            margin-bottom: 16px;
        }
        .icon { font-size: 56px; margin-bottom: 20px; }
        h1 { color: white; font-size: 24px; font-weight: 700; margin-bottom: 12px; }
        p  { color: #94A3B8; font-size: 15px; line-height: 1.6; margin-bottom: 32px; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            margin: 0 6px;
            transition: all .2s;
        }
        .btn-primary { background: linear-gradient(135deg, #3B82F6, #6366F1); color: white; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #94A3B8; border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">🚫</div>
        <div class="error-code">403</div>
        <h1>Akses Ditolak</h1>
        <p>
            Anda tidak memiliki izin untuk mengakses halaman ini.
            Hubungi administrator jika Anda merasa ini adalah kesalahan.
        </p>
        <div>
            <a href="javascript:history.back()" class="btn btn-secondary">← Kembali</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('peserta.dashboard') }}"
                   class="btn btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            @endauth
        </div>
    </div>
</body>
</html>
