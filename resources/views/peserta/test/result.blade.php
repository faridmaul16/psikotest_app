<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ujian — PsikoTest Online</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #F1F5F9; min-height: 100vh; padding: 32px 16px; }

        @keyframes countUp { from { opacity: 0; transform: scale(0.5); } to { opacity: 1; transform: scale(1); } }
        .score-anim { animation: countUp 0.8s cubic-bezier(0.34,1.56,0.64,1) forwards; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeInUp 0.5s ease forwards; }
        .fade-in-1 { animation-delay: 0.1s; opacity: 0; }
        .fade-in-2 { animation-delay: 0.25s; opacity: 0; }
        .fade-in-3 { animation-delay: 0.4s; opacity: 0; }

        .circle-progress {
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>
</head>
<body>
<div style="max-width:700px;margin:0 auto;">

    {{-- Header card --}}
    <div style="background:white;border-radius:24px;border:1px solid #E2E8F0;overflow:hidden;margin-bottom:20px;" class="fade-in fade-in-1">
        {{-- <div style="background:linear-gradient(135deg,#{{ $sc->status === 'completed' ? '1E3A8A,3B82F6' : '991B1B,DC2626' }});padding:40px;text-align:center;color:white;">

            @if($sc->status === 'completed')
            <div style="position:relative;width:140px;height:140px;margin:0 auto 20px;" class="score-anim">
                <svg width="140" height="140" viewBox="0 0 140 140">
                    <circle cx="70" cy="70" r="58" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="10"/>
                    <circle cx="70" cy="70" r="58" fill="none" stroke="white" stroke-width="10"
                            stroke-dasharray="{{ 2 * M_PI * 58 }}"
                            stroke-dashoffset="{{ 2 * M_PI * 58 * (1 - ($sc->result?->percentage ?? 0) / 100) }}"
                            stroke-linecap="round"
                            class="circle-progress"/>
                </svg>
                <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <div style="font-size:36px;font-weight:800;line-height:1;">{{ number_format($sc->result?->percentage ?? 0, 0) }}</div>
                    <div style="font-size:14px;opacity:0.8;">%</div>
                </div>
            </div>

            <h1 style="font-size:26px;font-weight:800;margin-bottom:8px;color: #000000">
                @if($sc->result?->is_passed) 🎉 Selamat, Anda Lulus! @else Ujian Selesai @endif
            </h1>
            <p style="opacity:0.8;font-size:14px; color: #000000">{{ $sc->candidate->name }} · {{ $sc->session->session_name }}</p>

            @else
            <div style="font-size:64px;margin-bottom:16px;">✅</div>
            <h1 style="font-size:26px;font-weight:800;margin-bottom:8px;color: #000000">Ujian Telah Diselesaikan</h1>
            <p style="color: #000000;">Terima kasih telah mengikuti psikotes.</p>
            @endif
        </div> --}}

        <div style="padding:32px;">
            @if(false)
            {{-- <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px;">
                <div style="text-align:center;padding:16px;background:#F8FAFC;border-radius:14px;">
                    <div style="font-size:28px;font-weight:800;color:#{{ $sc->result->is_passed ? '059669' : 'DC2626' }};">
                        {{ number_format($sc->result->percentage, 1) }}%
                    </div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:4px;">Nilai Anda</div>
                </div>
                <div style="text-align:center;padding:16px;background:#F8FAFC;border-radius:14px;">
                    <div style="font-size:28px;font-weight:800;color:#3B82F6;">{{ $sc->session->package->passing_score }}%</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:4px;">Nilai Minimum</div>
                </div>
                <div style="text-align:center;padding:16px;background:#F8FAFC;border-radius:14px;">
                    <div style="font-size:28px;font-weight:800;color:#8B5CF6;">{{ $sc->elapsed_minutes }}'</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:4px;">Durasi Pengerjaan</div>
                </div>
            </div> --}}

            {{-- @if($sc->result->category_scores)
            <h3 style="font-size:14px;font-weight:700;color:#475569;margin-bottom:16px;">Skor per Kategori</h3>
            @foreach($sc->result->category_scores as $code => $catData)
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-size:14px;font-weight:600;color:#1E293B;">{{ $catData['name'] }}</span>
                    <span style="font-size:14px;font-weight:800;color:#3B82F6;">{{ $catData['percentage'] }}%</span>
                </div>
                <div style="height:10px;background:#E2E8F0;border-radius:100px;overflow:hidden;">
                    <div style="height:100%;width:{{ $catData['percentage'] }}%;background:linear-gradient(90deg,#3B82F6,#8B5CF6);border-radius:100px;transition:width 1s ease;"></div>
                </div>
                <div style="font-size:11px;color:#94A3B8;margin-top:3px;">
                    {{ $catData['score'] }} / {{ $catData['max_score'] }} poin
                </div>
            </div>
            @endforeach
            @endif --}}

            {{-- @if($sc->result->recommendation)
            <div style="margin-top:24px;padding:16px 20px;border-radius:14px;border:2px solid;
                {{ match($sc->result->recommendation) {
                    'highly_recommended' => 'background:#D1FAE5;border-color:#A7F3D0;',
                    'recommended'        => 'background:#DBEAFE;border-color:#BFDBFE;',
                    'consider'           => 'background:#FEF3C7;border-color:#FDE68A;',
                    default              => 'background:#FEE2E2;border-color:#FECACA;',
                } }}
                display:flex;align-items:center;gap:12px;">
                <div style="font-size:28px;">
                    {{ match($sc->result->recommendation) {
                        'highly_recommended' => '⭐',
                        'recommended'        => '👍',
                        'consider'           => '🤔',
                        default              => '❌',
                    } }}
                </div>
                <div>
                    <div style="font-weight:700;font-size:15px;color:#1E293B;">{{ $sc->result->recommendation_label }}</div>
                    <div style="font-size:12px;color:#64748B;">Status rekomendasi dari tim HR</div>
                </div>
            </div>
            @endif --}}

            @else
            {{-- Result not shown to candidate --}}
            <div style="text-align:center;padding:32px 0;">
                <div style="font-size:48px;margin-bottom:16px;">⏳</div>
                <h3 style="font-size:18px;font-weight:700;color:#1E293B;margin-bottom:8px;">Ujian Berhasil Diselesaikan</h3>
                <p style="color:#64748B;font-size:14px;line-height:1.6;max-width:400px;margin:0 auto;">
                    Jawaban Anda telah berhasil disimpan. Tim HR akan menghubungi Anda mengenai hasil seleksi melalui email yang terdaftar.
                </p>
                <div style="margin-top:20px;padding:16px 20px;background:#F8FAFC;border-radius:12px;display:inline-block;text-align:left;">
                    <div style="font-size:12px;color:#94A3B8;">Total soal dijawab</div>
                    <div style="font-size:24px;font-weight:800;color:#1E293B;">{{ $sc->answers->count() }} / {{ $sc->session->package->total_questions }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Info card --}}
    <div style="background:white;border-radius:16px;border:1px solid #E2E8F0;padding:24px;" class="fade-in fade-in-2">
        <h3 style="font-size:14px;font-weight:700;color:#475569;margin-bottom:16px;">Informasi Selanjutnya</h3>
        <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:12px;">
            <div style="width:32px;height:32px;background:#DBEAFE;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">📧</div>
            <div>
                <div style="font-size:14px;font-weight:600;color:#1E293B;">Konfirmasi via Email</div>
                <div style="font-size:13px;color:#94A3B8;">Anda akan menerima konfirmasi partisipasi ke {{ $sc->candidate->email }}</div>
            </div>
        </div>
        <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:12px;">
            <div style="width:32px;height:32px;background:#D1FAE5;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">📞</div>
            <div>
                <div style="font-size:14px;font-weight:600;color:#1E293B;">Tunggu Informasi HR</div>
                <div style="font-size:13px;color:#94A3B8;">Tim HR akan menghubungi Anda untuk tahap selanjutnya</div>
            </div>
        </div>
        <div style="display:flex;align-items:flex-start;gap:12px;">
            <div style="width:32px;height:32px;background:#FEF3C7;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">📋</div>
            <div>
                <div style="font-size:14px;font-weight:600;color:#1E293B;">Posisi yang Dilamar</div>
                <div style="font-size:13px;color:#94A3B8;">{{ $sc->session->position_applied ?? '-' }} — {{ $sc->session->department ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div style="text-align:center;margin-top:20px;color:#94A3B8;font-size:12px;" class="fade-in fade-in-3">
        Anda dapat menutup halaman ini. Data ujian Anda telah tersimpan dengan aman.
    </div>
</div>
</body>
</html>
