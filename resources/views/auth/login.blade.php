<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PsikoTest HR</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }

        body {
            background: #0F172A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
            top: -200px; left: -200px;
            animation: pulse 4s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139,92,246,0.12) 0%, transparent 70%);
            bottom: -150px; right: -150px;
            animation: pulse 4s ease-in-out infinite reverse;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.6; }
            50% { transform: scale(1.1); opacity: 1; }
        }

        .login-card {
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 10;
        }

        .input-field {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 13px 16px;
            color: white;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .input-field::placeholder { color: #64748B; }
        .input-field:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
        }

        .btn-login {
            width: 100%;
            background: #3B82F6;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(59,130,246,0.4);
        }
        .btn-login:active { transform: translateY(0); }

        .label { color: #94A3B8; font-size: 13px; font-weight: 600; margin-bottom: 6px; display: block; }
        .error-msg { color: #F87171; font-size: 12px; margin-top: 4px; }

        /* Grid pattern */
        .grid-bg {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .logo-icon { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body>
    <div class="grid-bg"></div>

    <div class="login-card">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="logo-icon w-16 h-16 rounded-2xl bg-gradient-to-br  flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/30">
                <img src="{{ asset('style/img/logohr.png') }}" alt="Logo" class="w-16 h-16">
            </div>
            <h1 class="text-2xl font-bold text-white">PsikoTest HR</h1>
            <p class="text-slate-400 text-sm mt-1">Sistem Psikotes Online Rekrutmen</p>
        </div>

        {{-- Error --}}
        @if($errors->any())
            <div style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3); border-radius:10px; padding:12px 16px; color:#F87171; font-size:13px; margin-bottom:20px; display:flex; align-items:center; gap:8px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div style="margin-bottom:20px;">
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="input-field" placeholder="admin@psikotest.com" required autofocus>
            </div>

            <div style="margin-bottom:28px;">
                <label class="label">Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="password"
                           class="input-field" placeholder="••••••••" required>
                    <button type="button" onclick="togglePass()"
                            style="position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#64748B;">
                        <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
                <label style="display:flex;align-items:center;gap:8px;color:#94A3B8;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="remember"
                           style="accent-color:#3B82F6;width:15px;height:15px;">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Dashboard
            </button>
        </form>

        {{-- Footer info --}}
        <div style="margin-top:32px;padding-top:24px;border-top:1px solid rgba(255,255,255,0.08);text-align:center;">
            <p style="color:#475569;font-size:12px;">
                Untuk peserta tes, gunakan link undangan yang diterima via email
            </p>
        </div>
    </div>

    <script>
        function togglePass() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            pw.type = pw.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
