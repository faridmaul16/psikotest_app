<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waktu Ujian Habis</title>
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
        <div style="font-size: 64px; margin-bottom: 20px;">⌛</div>
        <h1 style="font-size: 24px; font-weight: 800; color: #1E293B; margin-bottom: 10px;">Waktu Ujian Telah Habis</h1>
        <p style="font-size: 15px; color: #64748B; line-height: 1.6; margin-bottom: 24px;">
            Maaf, batas waktu sesi ujian ini telah berakhir. Anda tidak dapat lagi mengakses ujian ini.
        </p>
        <div style="background: #FEE2E2; border-radius: 12px; padding: 16px 20px; margin-bottom: 20px;">
            <div style="font-size: 13px; color: #991B1B; font-weight: 600;">Sesi Berakhir</div>
            <div style="font-size: 16px; font-weight: 800; color: #7F1D1D; margin-top: 4px;">
                {{ $session->end_datetime->format('d M Y, H:i') }} WIB
            </div>
        </div>
        <p style="font-size: 13px; color: #94A3B8; line-height: 1.5;">
            Untuk informasi lebih lanjut mengenai jadwal rekrutmen berikutnya, silakan hubungi tim HR.
        </p>
    </div>
</body>
</html>
