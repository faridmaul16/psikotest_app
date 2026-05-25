<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Sudah Selesai — PsikoTest</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #F1F5F9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 24px; padding: 48px; max-width: 500px; width: 100%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size:64px;margin-bottom:20px;">✅</div>
        <h1 style="font-size:24px;font-weight:800;color:#1E293B;margin-bottom:10px;">Anda Sudah Menyelesaikan Ujian Ini</h1>
        <p style="font-size:15px;color:#64748B;line-height:1.6;margin-bottom:24px;">
            Jawaban Anda sudah tersimpan dan tidak dapat diubah lagi.
            Tim HR akan menghubungi Anda melalui email mengenai hasil seleksi.
        </p>

        @if(isset($sc))
        <div style="background:#F8FAFC;border-radius:14px;padding:20px;margin-bottom:20px;text-align:left;">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F1F5F9;">
                <span style="font-size:13px;color:#64748B;">Nama</span>
                <span style="font-size:13px;font-weight:600;color:#1E293B;">{{ $sc->candidate->name }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F1F5F9;">
                <span style="font-size:13px;color:#64748B;">Sesi</span>
                <span style="font-size:13px;font-weight:600;color:#1E293B;">{{ $sc->session->session_name }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F1F5F9;">
                <span style="font-size:13px;color:#64748B;">Posisi</span>
                <span style="font-size:13px;font-weight:600;color:#1E293B;">{{ $sc->session->position_applied }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;">
                <span style="font-size:13px;color:#64748B;">Selesai pada</span>
                <span style="font-size:13px;font-weight:600;color:#1E293B;">{{ $sc->completed_at?->format('d M Y, H:i') ?? '-' }}</span>
            </div>
        </div>

        {{-- Jika hasil ditampilkan ke kandidat --}}
        @if($sc->result && $sc->session->package->show_result_to_candidate && $sc->result->is_published)
        <a href="{{ route('peserta.test.result', $sc->invitation_token) }}"
           style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:linear-gradient(135deg,#3B82F6,#6366F1);color:white;border-radius:12px;font-weight:700;font-size:14px;text-decoration:none;">
            📊 Lihat Hasil Ujian
        </a>
        @else
        <div style="background:#DBEAFE;border-radius:12px;padding:14px 16px;font-size:13px;color:#1D4ED8;">
            Hasil akan diberitahukan oleh tim HR melalui email <strong>{{ $sc->candidate->email }}</strong>
        </div>
        @endif
        @endif
    </div>
</body>
</html>
