<?php
// ============================================================
// FILE: app/Mail/TestInvitationMail.php
// ============================================================
namespace App\Mail;

use App\Models\SessionCandidate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $invitationUrl;

    public function __construct(
        public SessionCandidate $sessionCandidate,
        public string           $type = 'initial'  // 'initial' | 'reminder' | 'result'
    ) {
        $this->invitationUrl = url('/test/start/' . $sessionCandidate->invitation_token);
    }

    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'reminder' => '🔔 Pengingat: Jadwal Psikotes Anda Segera Dimulai',
            'result'   => '📋 Hasil Psikotes Anda Telah Tersedia',
            default    => '📩 Undangan Psikotes — ' . $this->sessionCandidate->session->position_applied,
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.test-invitation',
            with: [
                'candidate'     => $this->sessionCandidate->candidate,
                'session'       => $this->sessionCandidate->session,
                'invitationUrl' => $this->invitationUrl,
                'type'          => $this->type,
            ]
        );
    }
}
