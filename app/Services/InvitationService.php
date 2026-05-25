<?php

namespace App\Services;

use App\Models\SessionCandidate;
use App\Models\TestSession;
use App\Models\User;
use App\Models\InvitationLog;
use App\Mail\TestInvitationMail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class InvitationService
{
    /**
     * Undang satu kandidat ke sesi tes
     */
    public function invite(TestSession $session, array $candidateData): SessionCandidate
    {
        // Buat atau temukan user kandidat berdasarkan email
        $candidate = User::firstOrCreate(
            ['email' => $candidateData['email']],
            [
                'name'      => $candidateData['name'],
                'phone'     => $candidateData['phone'] ?? null,
                'password'  => Hash::make(Str::random(16)),
                'role'      => 'candidate',
                'is_active' => true,
            ]
        );

        // Jika user sudah ada, update nama jika berbeda
        if (!$candidate->wasRecentlyCreated && $candidate->name !== $candidateData['name']) {
            $candidate->update(['name' => $candidateData['name']]);
        }

        // Cek apakah kandidat sudah diundang ke sesi ini
        $existing = SessionCandidate::where('session_id', $session->id)
            ->where('candidate_id', $candidate->id)
            ->first();

        if ($existing) {
            // Kirim ulang undangan jika belum selesai
            if (!in_array($existing->status, ['completed', 'disqualified'])) {
                $this->sendInvitationEmail($existing, $candidate->email, 'initial');
            }
            return $existing;
        }

        // Buat record undangan baru
        $sessionCandidate = SessionCandidate::create([
            'session_id'         => $session->id,
            'candidate_id'       => $candidate->id,
            'invitation_token'   => Str::random(64),
            'status'             => 'invited',
            'invitation_sent_at' => now(),
        ]);

        // Kirim email undangan
        $this->sendInvitationEmail($sessionCandidate, $candidate->email, 'initial');

        return $sessionCandidate;
    }

    /**
     * Undang banyak kandidat sekaligus
     */
    public function inviteBulk(TestSession $session, array $candidates): array
    {
        $results = ['success' => 0, 'failed' => 0, 'errors' => []];

        foreach ($candidates as $candidateData) {
            try {
                $this->invite($session, $candidateData);
                $results['success']++;
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = ($candidateData['email'] ?? '?') . ': ' . $e->getMessage();
                Log::error('Gagal mengundang kandidat', [
                    'email'   => $candidateData['email'] ?? null,
                    'session' => $session->id,
                    'error'   => $e->getMessage(),
                ]);
            }
        }

        return $results;
    }

    /**
     * Kirim reminder ke kandidat yang belum mengerjakan
     */
    public function sendReminders(TestSession $session): int
    {
        $pending = $session->candidates()
            ->whereIn('status', ['invited', 'confirmed'])
            ->with('candidate')
            ->get();

        $count = 0;
        foreach ($pending as $sc) {
            try {
                $this->sendInvitationEmail($sc, $sc->candidate->email, 'reminder');
                $count++;
            } catch (\Exception $e) {
                Log::error('Gagal kirim reminder', [
                    'candidate' => $sc->candidate->email,
                    'error'     => $e->getMessage(),
                ]);
            }
        }

        return $count;
    }

    /**
     * Kirim email undangan / reminder
     */
    private function sendInvitationEmail(
        SessionCandidate $sc,
        string           $email,
        string           $type = 'initial'
    ): void {
        $invitationUrl = url('/test/start/' . $sc->invitation_token);
        $status        = 'sent';

        // Selalu log URL ke file log agar bisa diakses tanpa email
        Log::info("📧 Undangan Psikotes [{$type}]", [
            'to'             => $email,
            'candidate'      => $sc->candidate->name ?? '-',
            'session'        => $sc->session->session_name ?? '-',
            'invitation_url' => $invitationUrl,
            'token'          => $sc->invitation_token,
        ]);

        try {
            Mail::to($email)->send(new TestInvitationMail($sc, $type));

            // Update timestamp pengiriman hanya jika berhasil
            $sc->update(['invitation_sent_at' => now()]);

        } catch (\Exception $e) {
            $status = 'failed';

            Log::error("❌ Gagal kirim email undangan [{$type}]", [
                'to'    => $email,
                'error' => $e->getMessage(),
                'note'  => "Link manual: {$invitationUrl}",
            ]);

            // Tetap lanjut, jangan throw — simpan di log agar HR bisa copy link manual
        }

        // Catat log pengiriman (berhasil maupun gagal)
        InvitationLog::create([
            'session_candidate_id' => $sc->id,
            'email_to'             => $email,
            'type'                 => $type,
            'status'               => $status,
            'sent_at'              => now(),
        ]);
    }
}
