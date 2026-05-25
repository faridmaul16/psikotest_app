{{-- ============================================================ --}}
{{-- FILE: resources/views/peserta/test/not-started.blade.php    --}}
{{-- ============================================================ --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Belum Dimulai</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #F1F5F9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 24px; padding: 48px; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size: 64px; margin-bottom: 20px;">⏳</div>
        <h1 style="font-size: 24px; font-weight: 800; color: #1E293B; margin-bottom: 10px;">Ujian Belum Dimulai</h1>
        <p style="font-size: 15px; color: #64748B; line-height: 1.6; margin-bottom: 24px;">
            Sesi ujian ini belum dibuka. Mohon kembali pada waktu yang telah dijadwalkan.
        </p>
        <div style="background: #DBEAFE; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
            <div style="font-size: 13px; color: #1D4ED8; font-weight: 600;">Jadwal Mulai</div>
            <div style="font-size: 18px; font-weight: 800; color: #1E3A8A; margin-top: 4px;">
                {{ $session->start_datetime->format('d M Y, H:i') }} WIB
            </div>
            <div style="font-size: 13px; color: #3B82F6; margin-top: 6px;">
                {{ $session->start_datetime->diffForHumans() }}
            </div>
        </div>
        <p style="font-size: 13px; color: #94A3B8;">Halaman ini akan otomatis memuat ulang saat ujian dimulai.</p>
    </div>
</body>
</html>
