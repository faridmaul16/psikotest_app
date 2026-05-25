<?php
// ============================================================
// FILE: routes/console.php
// ============================================================

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\TestSession;
use App\Models\SessionCandidate;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ── Scheduled tasks ───────────────────────────────────────────

// Update status sesi menjadi 'ongoing' saat waktu mulai tiba
Schedule::call(function () {
    TestSession::where('status', 'published')
        ->where('start_datetime', '<=', now())
        ->where('end_datetime', '>=', now())
        ->update(['status' => 'ongoing']);

    // Update menjadi 'completed' saat waktu selesai
    TestSession::where('status', 'ongoing')
        ->where('end_datetime', '<', now())
        ->update(['status' => 'completed']);

    // Auto-mark absent untuk kandidat yang tidak mengerjakan
    $completedSessions = TestSession::where('status', 'completed')->pluck('id');
    SessionCandidate::whereIn('session_id', $completedSessions)
        ->where('status', 'invited')
        ->update(['status' => 'absent']);

})->everyFiveMinutes()->name('update-session-status');

// Kirim reminder 1 jam sebelum ujian dimulai
Schedule::call(function () {
    $sessions = TestSession::where('status', 'published')
        ->whereBetween('start_datetime', [now()->addMinutes(55), now()->addMinutes(65)])
        ->with('candidates.candidate')
        ->get();

    foreach ($sessions as $session) {
        app(\App\Services\InvitationService::class)->sendReminders($session);
    }
})->hourly()->name('send-test-reminders');

// Bersihkan activity log lama (lebih dari 90 hari)
Schedule::call(function () {
    \App\Models\ActivityLog::where('created_at', '<', now()->subDays(90))->delete();
})->weekly()->name('cleanup-activity-logs');
