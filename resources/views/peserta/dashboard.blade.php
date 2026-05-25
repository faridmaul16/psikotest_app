<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta — PsikoTest</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #F1F5F9; min-height: 100vh; }
    </style>
</head>
<body>
    {{-- Header --}}
    <header style="background:white;border-bottom:1px solid #E2E8F0;padding:0 24px;height:64px;display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#3B82F6,#6366F1);display:flex;align-items:center;justify-content:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                </svg>
            </div>
            <span style="font-weight:800;color:#1E293B;font-size:16px;">PsikoTest HR</span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <span style="font-size:14px;color:#64748B;">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button style="padding:7px 14px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <div style="max-width:800px;margin:0 auto;padding:32px 20px;">
        {{-- Welcome --}}
        <div style="background:linear-gradient(135deg,#1E3A8A,#3B82F6);border-radius:20px;padding:32px;color:white;margin-bottom:24px;">
            <h1 style="font-size:24px;font-weight:800;margin-bottom:6px;">
                Selamat datang, {{ auth()->user()->name }}! 👋
            </h1>
            <p style="opacity:0.8;font-size:14px;">
                Berikut adalah daftar sesi psikotes yang perlu Anda ikuti.
            </p>
        </div>

        {{-- Sessions list --}}
        <div style="display:flex;flex-direction:column;gap:14px;">
            @forelse($sessions as $sc)
            <div style="background:white;border-radius:16px;border:1px solid #E2E8F0;overflow:hidden;">
                <div style="padding:20px;display:flex;align-items:flex-start;gap:16px;">
                    <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#3B82F6,#8B5CF6);
                                 display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:16px;flex-shrink:0;">
                        {{ strtoupper(substr($sc->session->session_code, -2)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:16px;font-weight:700;color:#1E293B;margin-bottom:4px;">
                            {{ $sc->session->session_name }}
                        </div>
                        <div style="font-size:13px;color:#64748B;margin-bottom:10px;">
                            {{ $sc->session->position_applied }} · {{ $sc->session->department }}
                        </div>
                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <span style="font-size:12px;color:#64748B;background:#F8FAFC;padding:4px 10px;border-radius:8px;">
                                📅 {{ $sc->session->start_datetime->format('d M Y, H:i') }}
                            </span>
                            <span style="font-size:12px;color:#64748B;background:#F8FAFC;padding:4px 10px;border-radius:8px;">
                                ⏱ {{ $sc->session->package->total_duration }} menit
                            </span>
                            <span style="font-size:12px;color:#64748B;background:#F8FAFC;padding:4px 10px;border-radius:8px;">
                                📋 {{ $sc->session->package->total_questions }} soal
                            </span>
                        </div>
                    </div>
                    <div style="text-align:right;flex-shrink:0;">
                        @if($sc->status === 'completed')
                            @if($sc->result)
                            <div style="font-size:28px;font-weight:800;color:{{ $sc->result->is_passed?'#059669':'#DC2626' }};">
                                {{ number_format($sc->result->percentage,0) }}%
                            </div>
                            <div style="font-size:12px;color:#94A3B8;">{{ $sc->result->is_passed?'Lulus':'Tidak Lulus' }}</div>
                            @else
                            <span style="padding:6px 12px;background:#D1FAE5;color:#065F46;border-radius:8px;font-size:13px;font-weight:700;">✓ Selesai</span>
                            @endif
                        @elseif($sc->status === 'in_progress')
                            <a href="{{ route('peserta.test.question', [$sc->invitation_token, 1]) }}"
                               style="padding:10px 16px;background:#F59E0B;color:white;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;display:inline-block;">
                               Lanjutkan →
                            </a>
                        @elseif(now()->between($sc->session->start_datetime, $sc->session->end_datetime))
                            <a href="{{ route('peserta.test.start', $sc->invitation_token) }}"
                               style="padding:10px 16px;background:linear-gradient(135deg,#3B82F6,#6366F1);color:white;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;display:inline-block;">
                               Mulai Tes →
                            </a>
                        @elseif(now()->lt($sc->session->start_datetime))
                            <div style="font-size:12px;color:#94A3B8;">Belum dimulai</div>
                            <div style="font-size:13px;font-weight:600;color:#3B82F6;">{{ $sc->session->start_datetime->diffForHumans() }}</div>
                        @else
                            <span style="padding:6px 12px;background:#F1F5F9;color:#94A3B8;border-radius:8px;font-size:13px;font-weight:600;">Kadaluarsa</span>
                        @endif
                    </div>
                </div>

                @if($sc->status === 'completed' && $sc->result && $sc->result->category_scores)
                <div style="padding:14px 20px;border-top:1px solid #F8FAFC;background:#F8FAFC;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @foreach($sc->result->category_scores as $code => $data)
                        <div style="font-size:12px;padding:4px 10px;background:white;border:1px solid #E2E8F0;border-radius:8px;">
                            <span style="color:#64748B;">{{ $code }}:</span>
                            <strong style="color:#3B82F6;"> {{ $data['percentage'] }}%</strong>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @empty
            <div style="text-align:center;padding:64px;background:white;border-radius:16px;border:2px dashed #E2E8F0;color:#94A3B8;">
                <div style="font-size:48px;margin-bottom:16px;">📭</div>
                <h3 style="font-size:18px;font-weight:700;margin-bottom:8px;">Belum ada undangan tes</h3>
                <p style="font-size:14px;">Tim HR akan mengirimkan undangan tes ke email Anda.</p>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>
