<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestInvitationMail;
use App\Models\SessionCandidate;

class EmailSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Halaman pengaturan & test email
     */
    public function index()
    {
        return view('admin.settings.email');
    }

    /**
     * Kirim email test via AJAX
     */
    public function test(Request $request)
    {
        $request->validate([
            'to'   => 'required|email',
            'type' => 'required|in:simple,invitation',
        ]);

        try {
            if ($request->type === 'invitation') {
                // Cari sesi kandidat manapun untuk dijadikan contoh
                $sc = SessionCandidate::with(['session.package', 'candidate'])
                    ->whereHas('session')
                    ->latest()
                    ->first();

                if ($sc) {
                    // Override alamat tujuan ke email test
                    Mail::to($request->to)
                        ->send(new TestInvitationMail($sc, 'initial'));
                } else {
                    // Fallback ke email sederhana jika belum ada sesi
                    $this->sendSimpleMail($request->to);
                }
            } else {
                $this->sendSimpleMail($request->to);
            }

            return response()->json([
                'success' => true,
                'message' => 'Email berhasil dikirim ke ' . $request->to,
            ]);

        } catch (\Symfony\Component\Mailer\Exception\TransportException $e) {
            return response()->json([
                'success' => false,
                'message' => $this->friendlyError($e->getMessage()),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $this->friendlyError($e->getMessage()),
            ], 422);
        }
    }

    /**
     * Kirim email sederhana (tanpa template khusus)
     */
    private function sendSimpleMail(string $to): void
    {
        $appName = config('app.name', 'PsikoTest HR');
        $from    = config('mail.from.address');
        $host    = config('mail.mailers.smtp.host');

        Mail::raw(
            "Halo,\n\n"
            . "Ini adalah email percobaan dari aplikasi {$appName}.\n\n"
            . "Jika Anda menerima email ini, berarti konfigurasi SMTP Anda sudah benar.\n\n"
            . "Detail konfigurasi:\n"
            . "- SMTP Host   : {$host}\n"
            . "- From Address: {$from}\n"
            . "- Dikirim pada: " . now()->format('d M Y H:i:s') . "\n\n"
            . "Salam,\n{$appName}",
            function ($message) use ($to, $appName) {
                $message->to($to)
                        ->subject("[{$appName}] Email Test — " . now()->format('d M Y H:i'));
            }
        );
    }

    /**
     * Ubah pesan error teknis menjadi pesan yang mudah dipahami
     */
    private function friendlyError(string $raw): string
    {
        $raw = strtolower($raw);

        if (str_contains($raw, 'authentication failed') || str_contains($raw, '535')) {
            return 'Autentikasi gagal. Periksa MAIL_USERNAME dan MAIL_PASSWORD di file .env. '
                 . 'Jika menggunakan Gmail, pastikan menggunakan App Password (bukan password akun biasa).';
        }

        if (str_contains($raw, 'connection refused') || str_contains($raw, 'connection timed out')) {
            return 'Tidak dapat terhubung ke server SMTP (' . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port') . '). '
                 . 'Periksa MAIL_HOST dan MAIL_PORT, serta pastikan hosting mengizinkan koneksi keluar ke port tersebut.';
        }

        if (str_contains($raw, 'ssl') || str_contains($raw, 'tls') || str_contains($raw, 'certificate')) {
            return 'Kesalahan enkripsi SSL/TLS. Coba ubah MAIL_ENCRYPTION=tls atau MAIL_ENCRYPTION=ssl di .env.';
        }

        if (str_contains($raw, 'smtp authentication')) {
            return 'SMTP Authentication tidak diaktifkan pada akun email ini. '
                 . 'Untuk Outlook/Office 365: aktifkan di Microsoft 365 Admin Center → Users → Manage email apps → Authenticated SMTP.';
        }

        if (str_contains($raw, 'invalid address') || str_contains($raw, 'cannot send')) {
            return 'Alamat pengirim tidak valid. Periksa MAIL_FROM_ADDRESS di .env.';
        }

        // Kembalikan pesan asli jika tidak ada yang cocok
        return 'Error: ' . substr($raw, 0, 300);
    }
}
