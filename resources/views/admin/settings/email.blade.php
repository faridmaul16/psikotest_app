@extends('layouts.admin')
@section('title', 'Pengaturan Email')
@section('page-title', 'Pengaturan Email')
@section('page-subtitle', 'Konfigurasi dan uji coba pengiriman email undangan')

@section('content')

{{-- Warning jika pakai driver log / mailpit --}}
@php
    $mailer     = config('mail.default');
    $smtpHost   = config('mail.mailers.smtp.host', '');
    $isLog      = $mailer === 'log';
    $isMailpit  = str_contains($smtpHost, 'mailpit') || str_contains($smtpHost, 'localhost') || str_contains($smtpHost, '127.0.0.1') && config('mail.mailers.smtp.port') == 1025;
    $isDev      = $isLog || $isMailpit;
@endphp

@if($isDev)
<div style="background:#FEF3C7;border:1px solid #F59E0B;border-radius:14px;padding:16px 20px;margin-bottom:20px;display:flex;align-items:flex-start;gap:12px;">
    <span style="font-size:22px;flex-shrink:0;">⚠️</span>
    <div>
        <div style="font-size:14px;font-weight:800;color:#92400E;margin-bottom:4px;">
            Email belum dikonfigurasi — undangan TIDAK akan terkirim ke inbox kandidat
        </div>
        <div style="font-size:13px;color:#92400E;line-height:1.6;">
            Saat ini menggunakan driver <code style="background:#FCD34D;padding:1px 6px;border-radius:4px;">{{ $mailer }}</code>.
            Email hanya tersimpan di <code style="background:#FCD34D;padding:1px 6px;border-radius:4px;">storage/logs/laravel.log</code>, tidak dikirim ke inbox nyata.
            <br>Ikuti panduan di bawah untuk mengatur Gmail atau Outlook, lalu update file <code style="background:#FCD34D;padding:1px 6px;border-radius:4px;">.env</code> Anda.
            <br><strong>Sementara itu, gunakan tombol 🔗 Salin Link</strong> di halaman detail sesi untuk memberikan link ujian langsung ke kandidat.
        </div>
    </div>
</div>
@endif
<div style="max-width:860px;display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    {{-- ── Konfigurasi aktif ── --}}
    <div class="card" style="grid-column:1/-1;">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid #F1F5F9;">
            <div style="width:40px;height:40px;border-radius:10px;background:#DBEAFE;display:flex;align-items:center;justify-content:center;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
            </div>
            <div>
                <div style="font-size:15px;font-weight:800;color:#1E293B;">Konfigurasi Email Aktif</div>
                <div style="font-size:12px;color:#94A3B8;">Dibaca dari file <code style="background:#F1F5F9;padding:1px 6px;border-radius:4px;">.env</code></div>
            </div>
            <div style="margin-left:auto;">
                @php
                    $driver = config('mail.default');
                    $host   = config('mail.mailers.smtp.host', '-');
                    $port   = config('mail.mailers.smtp.port', '-');
                    $enc    = config('mail.mailers.smtp.encryption', '-');
                    $user   = config('mail.mailers.smtp.username', '-');
                    $from   = config('mail.from.address', '-');

                    $isOutlook = str_contains($host, 'office365') || str_contains($host, 'outlook');
                    $isGmail   = str_contains($host, 'gmail');
                    $providerLabel = $isOutlook ? 'Outlook / Office 365' : ($isGmail ? 'Gmail' : ucfirst($driver));
                    $providerColor = $isOutlook ? '#0078D4' : ($isGmail ? '#EA4335' : '#64748B');
                    $providerBg    = $isOutlook ? '#E8F1FB' : ($isGmail ? '#FEE2E2' : '#F1F5F9');
                @endphp
                <span style="padding:5px 14px;border-radius:100px;font-size:12px;font-weight:700;
                             background:{{ $providerBg }};color:{{ $providerColor }};">
                    {{ $providerLabel }}
                </span>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
            @foreach([
                ['MAIL_HOST',       $host,  'Server SMTP'],
                ['MAIL_PORT',       $port,  'Port'],
                ['MAIL_ENCRYPTION', $enc,   'Enkripsi'],
                ['MAIL_USERNAME',   $user,  'Username / Email Pengirim'],
                ['MAIL_FROM_ADDRESS',$from, 'From Address'],
                ['MAIL_PASSWORD',   '••••••••', 'Password'],
            ] as [$key, $val, $label])
            <div style="padding:12px 14px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;">
                <div style="font-size:10px;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">
                    {{ $label }}
                </div>
                <div style="font-size:13px;font-weight:600;color:#1E293B;font-family:'DM Mono',monospace;">
                    {{ $val ?: '-' }}
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top:14px;padding:12px 14px;background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;font-size:13px;color:#92400E;">
            ⚙️ Untuk mengubah konfigurasi, edit file <code style="background:#FCD34D;padding:1px 6px;border-radius:4px;">.env</code>
            di root project, lalu jalankan <code style="background:#FCD34D;padding:1px 6px;border-radius:4px;">php artisan config:clear</code>.
        </div>
    </div>

    {{-- ── Form test email ── --}}
    <div class="card">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:6px;">✉️ Kirim Email Test</h3>
        <p style="font-size:13px;color:#64748B;margin-bottom:20px;line-height:1.5;">
            Kirim email percobaan untuk memastikan konfigurasi SMTP berfungsi dengan benar.
        </p>

        <form id="test-form" onsubmit="sendTestEmail(event)">
            @csrf
            <div style="margin-bottom:14px;">
                <label class="form-label">Kirim ke Email <span style="color:red">*</span></label>
                <input type="email" id="test-email" name="to"
                       value="{{ auth()->user()->email }}"
                       class="form-input" placeholder="contoh@gmail.com" required>
                <div style="font-size:11px;color:#94A3B8;margin-top:4px;">
                    Email tujuan untuk menerima pesan percobaan
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label class="form-label">Tipe Email</label>
                <select id="test-type" name="type" class="form-input">
                    <option value="simple">Sederhana — pesan teks biasa</option>
                    <option value="invitation">Contoh Undangan Psikotes</option>
                </select>
            </div>

            <button type="submit" id="send-btn" class="btn btn-primary" style="width:100%;justify-content:center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="22" y1="2" x2="11" y2="13"/>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
                Kirim Email Test
            </button>
        </form>

        {{-- Result area --}}
        <div id="test-result" style="display:none;margin-top:16px;"></div>
    </div>

    {{-- ── Panduan konfigurasi ── --}}
    <div class="card">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;">📖 Panduan Konfigurasi</h3>

        {{-- Tab switcher --}}
        <div style="display:flex;gap:6px;margin-bottom:16px;background:#F1F5F9;padding:4px;border-radius:10px;">
            <button onclick="showGuide('outlook')" id="tab-outlook"
                    style="flex:1;padding:8px;border-radius:8px;font-size:13px;font-weight:700;border:none;cursor:pointer;background:#0078D4;color:white;transition:all .2s;">
                Outlook
            </button>
            <button onclick="showGuide('gmail')" id="tab-gmail"
                    style="flex:1;padding:8px;border-radius:8px;font-size:13px;font-weight:700;border:none;cursor:pointer;background:transparent;color:#64748B;transition:all .2s;">
                Gmail
            </button>
        </div>

        {{-- Outlook guide --}}
        <div id="guide-outlook">
            <div style="display:flex;flex-direction:column;gap:10px;">
                @foreach([
                    ['1', 'Aktifkan SMTP Auth', 'Microsoft 365 Admin Center → Users → pilih akun HR → Mail → Manage email apps → centang Authenticated SMTP'],
                    ['2', 'Isi file .env', null],
                    ['3', 'Jalankan config:clear', 'php artisan config:clear'],
                    ['4', 'Kirim email test', 'Gunakan form di sebelah kiri'],
                ] as [$step, $title, $desc])
                <div style="display:flex;gap:10px;align-items:flex-start;padding:12px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;">
                    <div style="min-width:24px;height:24px;border-radius:50%;background:#0078D4;color:white;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                        {{ $step }}
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#1E293B;">{{ $title }}</div>
                        @if($desc)
                        <div style="font-size:12px;color:#64748B;margin-top:3px;line-height:1.5;">{{ $desc }}</div>
                        @endif
                        @if($step === '2')
                        <div style="margin-top:8px;background:#0F172A;border-radius:8px;padding:10px 12px;font-family:'DM Mono',monospace;font-size:11px;color:#94A3B8;line-height:1.8;">
                            <span style="color:#7DD3FC;">MAIL_MAILER</span>=<span style="color:#86EFAC;">smtp</span><br>
                            <span style="color:#7DD3FC;">MAIL_HOST</span>=<span style="color:#86EFAC;">smtp.office365.com</span><br>
                            <span style="color:#7DD3FC;">MAIL_PORT</span>=<span style="color:#86EFAC;">587</span><br>
                            <span style="color:#7DD3FC;">MAIL_USERNAME</span>=<span style="color:#FCA5A5;">hr@perusahaan.com</span><br>
                            <span style="color:#7DD3FC;">MAIL_PASSWORD</span>=<span style="color:#FCA5A5;">password_outlook</span><br>
                            <span style="color:#7DD3FC;">MAIL_ENCRYPTION</span>=<span style="color:#86EFAC;">tls</span><br>
                            <span style="color:#7DD3FC;">MAIL_FROM_ADDRESS</span>=<span style="color:#FCA5A5;">hr@perusahaan.com</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Gmail guide --}}
        <div id="guide-gmail" style="display:none;">
            <div style="display:flex;flex-direction:column;gap:10px;">
                @foreach([
                    ['1', 'Aktifkan 2-Factor Auth', 'myaccount.google.com → Security → 2-Step Verification → aktifkan'],
                    ['2', 'Buat App Password', 'Security → App passwords → pilih "Other" → ketik "PsikoTest HR" → Generate → salin 16 karakter'],
                    ['3', 'Isi file .env', null],
                    ['4', 'Jalankan config:clear', 'php artisan config:clear'],
                    ['5', 'Kirim email test', 'Gunakan form di sebelah kiri'],
                ] as [$step, $title, $desc])
                <div style="display:flex;gap:10px;align-items:flex-start;padding:12px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;">
                    <div style="min-width:24px;height:24px;border-radius:50%;background:#EA4335;color:white;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                        {{ $step }}
                    </div>
                    <div>
                        <div style="font-size:13px;font-weight:700;color:#1E293B;">{{ $title }}</div>
                        @if($desc)
                        <div style="font-size:12px;color:#64748B;margin-top:3px;line-height:1.5;">{{ $desc }}</div>
                        @endif
                        @if($step === '3')
                        <div style="margin-top:8px;background:#0F172A;border-radius:8px;padding:10px 12px;font-family:'DM Mono',monospace;font-size:11px;color:#94A3B8;line-height:1.8;">
                            <span style="color:#7DD3FC;">MAIL_MAILER</span>=<span style="color:#86EFAC;">smtp</span><br>
                            <span style="color:#7DD3FC;">MAIL_HOST</span>=<span style="color:#86EFAC;">smtp.gmail.com</span><br>
                            <span style="color:#7DD3FC;">MAIL_PORT</span>=<span style="color:#86EFAC;">587</span><br>
                            <span style="color:#7DD3FC;">MAIL_USERNAME</span>=<span style="color:#FCA5A5;">hr@gmail.com</span><br>
                            <span style="color:#7DD3FC;">MAIL_PASSWORD</span>=<span style="color:#FCA5A5;">abcdefghijklmnop</span>
                            <span style="color:#6B7280;font-size:10px;"> ← app password</span><br>
                            <span style="color:#7DD3FC;">MAIL_ENCRYPTION</span>=<span style="color:#86EFAC;">tls</span><br>
                            <span style="color:#7DD3FC;">MAIL_FROM_ADDRESS</span>=<span style="color:#FCA5A5;">hr@gmail.com</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <div style="margin-top:12px;padding:10px 12px;background:#FEE2E2;border-radius:8px;font-size:12px;color:#991B1B;">
                ⚠️ Gmail gratis dibatasi 500 email/hari. Untuk produksi dengan banyak kandidat, gunakan Google Workspace atau layanan SMTP khusus.
            </div>
        </div>
    </div>

    {{-- ── Log pengiriman terakhir ── --}}
    <div class="card" style="grid-column:1/-1;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;">📋 Log Undangan Terakhir</h3>
        @php
            $logs = \App\Models\InvitationLog::with('sessionCandidate.candidate')
                ->orderByDesc('created_at')
                ->take(10)
                ->get();
        @endphp
        @if($logs->isEmpty())
        <div style="text-align:center;padding:32px;color:#94A3B8;">
            <svg style="margin:0 auto 8px;display:block;" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
            </svg>
            Belum ada log pengiriman email.
        </div>
        @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Penerima</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr>
                        <td>
                            <div style="font-size:14px;color:#1E293B;">{{ $log->email_to }}</div>
                            <div style="font-size:12px;color:#94A3B8;">{{ $log->sessionCandidate?->candidate?->name ?? '-' }}</div>
                        </td>
                        <td>
                            @php $typeMap = ['initial'=>['Undangan','badge-blue'],'reminder'=>['Reminder','badge-yellow'],'result'=>['Hasil','badge-purple']]; @endphp
                            <span class="badge {{ $typeMap[$log->type][1] ?? 'badge-gray' }}">
                                {{ $typeMap[$log->type][0] ?? $log->type }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $log->status === 'sent' ? 'badge-green' : 'badge-red' }}">
                                {{ $log->status === 'sent' ? '✓ Terkirim' : '✗ Gagal' }}
                            </span>
                        </td>
                        <td style="font-size:12px;color:#64748B;">
                            {{ $log->sent_at?->format('d M Y H:i') ?? $log->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function showGuide(type) {
    document.getElementById('guide-outlook').style.display = type === 'outlook' ? '' : 'none';
    document.getElementById('guide-gmail').style.display   = type === 'gmail'   ? '' : 'none';

    const outlookBtn = document.getElementById('tab-outlook');
    const gmailBtn   = document.getElementById('tab-gmail');

    if (type === 'outlook') {
        outlookBtn.style.background = '#0078D4';
        outlookBtn.style.color      = 'white';
        gmailBtn.style.background   = 'transparent';
        gmailBtn.style.color        = '#64748B';
    } else {
        gmailBtn.style.background   = '#EA4335';
        gmailBtn.style.color        = 'white';
        outlookBtn.style.background = 'transparent';
        outlookBtn.style.color      = '#64748B';
    }
}

async function sendTestEmail(e) {
    e.preventDefault();

    const btn    = document.getElementById('send-btn');
    const result = document.getElementById('test-result');
    const email  = document.getElementById('test-email').value;
    const type   = document.getElementById('test-type').value;

    btn.disabled    = true;
    btn.innerHTML   = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Mengirim...';
    result.style.display = 'none';

    try {
        const res  = await fetch('{{ route("admin.settings.email.test") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ to: email, type }),
        });

        const data = await res.json();

        result.style.display = 'block';
        if (data.success) {
            result.innerHTML = `
                <div style="padding:14px 16px;background:#D1FAE5;border:1px solid #A7F3D0;border-radius:10px;display:flex;align-items:flex-start;gap:10px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" style="flex-shrink:0;margin-top:1px;">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <div>
                        <div style="font-size:14px;font-weight:700;color:#065F46;">Email berhasil dikirim!</div>
                        <div style="font-size:12px;color:#059669;margin-top:2px;">Cek inbox <strong>${email}</strong> — mungkin masuk ke folder Spam/Junk.</div>
                    </div>
                </div>`;
        } else {
            result.innerHTML = `
                <div style="padding:14px 16px;background:#FEE2E2;border:1px solid #FECACA;border-radius:10px;">
                    <div style="font-size:14px;font-weight:700;color:#991B1B;margin-bottom:4px;">❌ Gagal mengirim email</div>
                    <div style="font-size:12px;color:#DC2626;font-family:'DM Mono',monospace;background:#FEF2F2;padding:8px;border-radius:6px;margin-top:8px;line-height:1.6;">${data.message}</div>
                    <div style="font-size:12px;color:#991B1B;margin-top:10px;">💡 Periksa kembali pengaturan <code>.env</code> lalu jalankan <code>php artisan config:clear</code></div>
                </div>`;
        }
    } catch (err) {
        result.style.display = 'block';
        result.innerHTML = `
            <div style="padding:14px 16px;background:#FEE2E2;border:1px solid #FECACA;border-radius:10px;">
                <div style="font-size:14px;font-weight:700;color:#991B1B;">❌ Terjadi kesalahan koneksi</div>
                <div style="font-size:12px;color:#DC2626;margin-top:4px;">${err.message}</div>
            </div>`;
    } finally {
        btn.disabled  = false;
        btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Kirim Email Test';
    }
}
</script>
<style>
@keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush
@endsection
