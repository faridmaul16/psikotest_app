<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $type === 'reminder' ? 'Pengingat Psikotes' : 'Undangan Psikotes' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #F1F5F9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1E293B;
        }
        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            padding: 32px 16px;
        }
        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #1E3A8A, #3B82F6);
            padding: 40px 36px;
            text-align: center;
            color: white;
        }
        .logo {
            width: 56px; height: 56px;
            background: rgba(255,255,255,0.2);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .body { padding: 36px; }
        .info-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #F1F5F9;
            font-size: 14px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #64748B; }
        .info-value { font-weight: 600; color: #1E293B; text-align: right; }
        .btn {
            display: block;
            background: linear-gradient(135deg, #3B82F6, #6366F1);
            color: white !important;
            text-decoration: none;
            text-align: center;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            margin: 24px 0;
        }
        .rule-box {
            background: #FEF3C7;
            border: 1px solid #FDE68A;
            border-radius: 10px;
            padding: 16px;
            margin: 16px 0;
        }
        .rule-item {
            font-size: 13px;
            color: #92400E;
            padding: 4px 0;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        .footer {
            background: #F8FAFC;
            padding: 24px 36px;
            text-align: center;
            color: #94A3B8;
            font-size: 12px;
        }
        .divider {
            height: 1px;
            background: #F1F5F9;
            margin: 20px 0;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">

        {{-- Header --}}
        <div class="header">
            <div class="logo">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                </svg>
            </div>
            <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 6px;">
                @if($type === 'reminder')
                    🔔 Pengingat Jadwal Psikotes
                @elseif($type === 'result')
                    📋 Hasil Psikotes Tersedia
                @else
                    📩 Undangan Psikotes Online
                @endif
            </h1>
            <p style="opacity: 0.8; font-size: 14px;">{{ $session->position_applied }} — {{ $session->department }}</p>
        </div>

        {{-- Body --}}
        <div class="body">
            <p style="font-size: 15px; color: #64748B; margin-bottom: 6px;">Kepada,</p>
            <p style="font-size: 18px; font-weight: 700; color: #1E293B; margin-bottom: 20px;">
                {{ $candidate->name }}
            </p>

            @if($type === 'initial')
            <p style="font-size: 14px; color: #475569; line-height: 1.7; margin-bottom: 16px;">
                Anda telah dipilih untuk mengikuti sesi psikotes dalam rangka seleksi posisi
                <strong>{{ $session->position_applied }}</strong> di departemen
                <strong>{{ $session->department }}</strong>.
                Silakan selesaikan tes sebelum batas waktu yang ditentukan.
            </p>
            @elseif($type === 'reminder')
            <p style="font-size: 14px; color: #475569; line-height: 1.7; margin-bottom: 16px;">
                Ini adalah pengingat bahwa sesi psikotes Anda akan segera dimulai.
                Pastikan Anda sudah siap mengikuti tes pada waktu yang telah dijadwalkan.
            </p>
            @endif

            {{-- Session info box --}}
            <div class="info-box">
                <div style="font-size: 12px; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 12px;">
                    Detail Sesi
                </div>
                <div class="info-row">
                    <span class="info-label">📋 Nama Sesi</span>
                    <span class="info-value">{{ $session->session_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">💼 Posisi</span>
                    <span class="info-value">{{ $session->position_applied }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">🏢 Departemen</span>
                    <span class="info-value">{{ $session->department }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📅 Jadwal Mulai</span>
                    <span class="info-value">{{ $session->start_datetime->format('d M Y, H:i') }} WIB</span>
                </div>
                <div class="info-row">
                    <span class="info-label">⏰ Batas Waktu</span>
                    <span class="info-value">{{ $session->end_datetime->format('d M Y, H:i') }} WIB</span>
                </div>
                <div class="info-row">
                    <span class="info-label">⏱ Durasi Tes</span>
                    <span class="info-value">{{ $session->package->total_duration }} Menit</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📝 Jumlah Soal</span>
                    <span class="info-value">{{ $session->package->total_questions }} Soal</span>
                </div>
            </div>

            {{-- CTA Button --}}
            @if($type !== 'result')
            <a href="{{ $invitationUrl }}" class="btn">
                🚀 Mulai Psikotes Sekarang
            </a>
            <p style="text-align:center;font-size:12px;color:#94A3B8;margin-top:-12px;margin-bottom:16px;">
                Atau salin link ini: <span style="color:#3B82F6;">{{ $invitationUrl }}</span>
            </p>
            @endif

            {{-- Rules --}}
            @if($type === 'initial')
            <div class="rule-box">
                <div style="font-size: 13px; font-weight: 700; color: #92400E; margin-bottom: 10px;">
                    ⚠️ Peraturan Penting
                </div>
                @foreach([
                    'Kerjakan tes secara mandiri tanpa bantuan pihak lain',
                    'Jangan buka tab atau jendela browser lain selama tes berlangsung',
                    'Pastikan koneksi internet Anda stabil',
                    'Timer berjalan otomatis dan tidak dapat dijeda',
                    'Pelanggaran dapat berakibat diskualifikasi',
                ] as $rule)
                <div class="rule-item">
                    <span>⚡</span>
                    <span>{{ $rule }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <div class="divider"></div>

            <p style="font-size: 13px; color: #94A3B8; line-height: 1.6;">
                Jika Anda memiliki pertanyaan, silakan hubungi tim HR kami.
                Email ini dikirim secara otomatis, mohon tidak membalas email ini.
            </p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p style="margin-bottom: 6px; font-weight: 600; color: #64748B;">PsikoTest HR — Sistem Rekrutmen Online</p>
            <p>© {{ date('Y') }} Departemen Human Resources. Seluruh hak dilindungi.</p>
            <p style="margin-top: 8px;">
                Email ini dikirim kepada <strong>{{ $candidate->email }}</strong>
            </p>
        </div>
    </div>
</div>
</body>
</html>
