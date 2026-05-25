<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Ujian — PsikoTest Online</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            background: white;
            border-radius: 24px;
            max-width: 680px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 40px 80px rgba(0,0,0,0.4);
        }
        .card-header {
            background: linear-gradient(135deg, #1E3A8A, #3B82F6);
            padding: 40px;
            color: white;
        }
        .card-body { padding: 40px; }
        .info-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .info-row:last-child { border-bottom: none; }
        .info-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .rule-item {
            display: flex; align-items: flex-start;
            gap: 10px; margin-bottom: 12px;
            padding: 12px 16px;
            background: #FEF3C7;
            border-radius: 10px;
            border-left: 3px solid #F59E0B;
        }
        .section-item {
            display: flex; align-items: center;
            gap: 12px; padding: 12px 16px;
            background: #F8FAFC;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .btn-start {
            width: 100%;
            background: linear-gradient(135deg, #3B82F6, #6366F1);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 16px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: -0.3px;
        }
        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(59,130,246,0.4);
        }
    </style>
</head>
<body>
<div class="card">
    {{-- Header --}}
    <div class="card-header">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
            <div style="width:56px;height:56px;background:rgba(255,255,255,0.15);border-radius:16px;display:flex;align-items:center;justify-content:center;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                </svg>
            </div>
            <div>
                <div style="font-size:12px;opacity:0.7;text-transform:uppercase;letter-spacing:0.1em;">Psikotes Online</div>
                <h1 style="font-size:22px;font-weight:800;margin:0;">{{ $sc->session->session_name }}</h1>
            </div>
        </div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <span style="background:rgba(255,255,255,0.15);padding:6px 14px;border-radius:100px;font-size:13px;font-weight:600;">
                📋 {{ $sc->session->package->total_questions }} Soal
            </span>
            <span style="background:rgba(255,255,255,0.15);padding:6px 14px;border-radius:100px;font-size:13px;font-weight:600;">
                ⏱ {{ $sc->session->package->total_duration }} Menit
            </span>
            <span style="background:rgba(255,255,255,0.15);padding:6px 14px;border-radius:100px;font-size:13px;font-weight:600;">
                🎯 Nilai Lulus: {{ $sc->session->package->passing_score }}%
            </span>
        </div>
    </div>

    <div class="card-body">
        {{-- Candidate info --}}
        <div style="background:#F8FAFC;border-radius:14px;padding:20px;margin-bottom:24px;">
            <h3 style="font-size:13px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:14px;">Informasi Peserta</h3>
            <div class="info-row" style="border-top:1px solid #F1F5F9;">
                <div class="info-icon" style="background:#DBEAFE;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:11px;color:#94A3B8;">Nama Lengkap</div>
                    <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $sc->candidate->name }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#D1FAE5;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:11px;color:#94A3B8;">Email</div>
                    <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $sc->candidate->email }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#EDE9FE;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:11px;color:#94A3B8;">Posisi yang Dilamar</div>
                    <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $sc->session->position_applied }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon" style="background:#FEF3C7;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:11px;color:#94A3B8;">Jadwal Ujian</div>
                    <div style="font-size:15px;font-weight:700;color:#1E293B;">
                        {{ $sc->session->start_datetime->format('d M Y, H:i') }} —
                        {{ $sc->session->end_datetime->format('H:i') }} WIB
                    </div>
                </div>
            </div>
        </div>

        {{-- Sections --}}
        <div style="margin-bottom:24px;">
            <h3 style="font-size:13px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;">Materi Ujian</h3>
            @foreach($sc->session->package->sections as $section)
            <div class="section-item">
                <div style="width:32px;height:32px;border-radius:8px;background:{{ $section->category->color }}20;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <div style="width:10px;height:10px;border-radius:50%;background:{{ $section->category->color }};"></div>
                </div>
                <div style="flex:1;">
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $section->category->name }}</div>
                    <div style="font-size:12px;color:#94A3B8;">{{ $section->question_count }} soal · {{ $section->duration }} menit</div>
                </div>
                <div style="font-size:12px;font-weight:700;color:{{ $section->category->color }};">
                    {{ $section->question_count }} soal
                </div>
            </div>
            @endforeach
        </div>

        {{-- Rules --}}
        <div style="margin-bottom:28px;">
            <h3 style="font-size:13px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;">⚠️ Peraturan Ujian</h3>
            @foreach([
                'Ujian dikerjakan secara mandiri dan jujur tanpa bantuan pihak lain.',
                'Dilarang membuka tab/jendela browser lain selama ujian berlangsung.',
                'Timer akan berjalan otomatis dan ujian berakhir saat waktu habis.',
                'Setiap perpindahan tab akan tercatat dan dapat berakibat diskualifikasi.',
                'Pastikan koneksi internet Anda stabil sebelum memulai.',
            ] as $rule)
            <div class="rule-item">
                <span style="font-size:14px;flex-shrink:0;">⚡</span>
                <span style="font-size:13px;color:#92400E;line-height:1.5;">{{ $rule }}</span>
            </div>
            @endforeach
        </div>

        {{-- Confirmation checkbox --}}
        <label style="display:flex;align-items:flex-start;gap:12px;margin-bottom:24px;cursor:pointer;">
            <input type="checkbox" id="agree-checkbox"
                   style="width:18px;height:18px;margin-top:2px;accent-color:#3B82F6;flex-shrink:0;">
            <span style="font-size:14px;color:#475569;line-height:1.5;">
                Saya memahami dan menyetujui seluruh peraturan ujian di atas, serta bersedia mengerjakan tes ini dengan jujur dan mandiri.
            </span>
        </label>

        {{-- Start button --}}
        <form action="{{ route('peserta.test.begin', $sc->invitation_token) }}" method="POST">
            @csrf
            <button type="submit" id="start-btn" class="btn-start" disabled
                    style="opacity:0.5;cursor:not-allowed;"
                    onclick="return confirm('Anda siap memulai ujian? Timer akan langsung berjalan.')">
                🚀 Mulai Ujian Sekarang
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('agree-checkbox').addEventListener('change', function() {
        const btn = document.getElementById('start-btn');
        btn.disabled = !this.checked;
        btn.style.opacity = this.checked ? '1' : '0.5';
        btn.style.cursor  = this.checked ? 'pointer' : 'not-allowed';
    });
</script>
</body>
</html>
