<?php
// ============================================================
// FILE: routes/api.php
// Endpoint AJAX untuk fitur real-time
// ============================================================

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ── API Endpoints ─────────────────────────────────────────────

// Status sesi (untuk kandidat memantau apakah ujian sudah bisa dimulai)
Route::get('/session-status/{token}', function (string $token) {
    $sc = \App\Models\SessionCandidate::where('invitation_token', $token)
        ->with('session')
        ->first();

    if (!$sc) return response()->json(['error' => 'Token tidak valid'], 404);

    $session = $sc->session;
    $now     = now();

    return response()->json([
        'session_status' => $session->status,
        'can_start'      => $now->between($session->start_datetime, $session->end_datetime)
                            && in_array($sc->status, ['invited', 'confirmed']),
        'remaining_time' => max(0, $now->diffInSeconds($session->end_datetime, false)),
        'candidate_status' => $sc->status,
    ]);
});

// Statistik dashboard HR (untuk auto-refresh)
Route::middleware('auth')->get('/admin/stats', function () {
    if (!auth()->user()?->isAdmin()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }

    return response()->json([
        'active_sessions' => \App\Models\TestSession::where('status', 'ongoing')->count(),
        'in_progress'     => \App\Models\SessionCandidate::where('status', 'in_progress')->count(),
        'completed_today' => \App\Models\TestResult::whereDate('created_at', today())->count(),
    ]);
});

// Save jawaban via AJAX (auto-save)
Route::post('/test/save-answer/{token}', function (Request $request, string $token) {
    $sc = \App\Models\SessionCandidate::where('invitation_token', $token)
        ->where('status', 'in_progress')
        ->first();

    if (!$sc) return response()->json(['error' => 'Sesi tidak valid'], 400);

    $validated = $request->validate([
        'question_id'      => 'required|exists:questions,id',
        'selected_option_id' => 'nullable|exists:question_options,id',
        'essay_answer'     => 'nullable|string',
        'likert_value'     => 'nullable|integer|between:1,5',
        'time_spent'       => 'nullable|integer',
    ]);

    $answer = \App\Models\CandidateAnswer::updateOrCreate(
        ['session_candidate_id' => $sc->id, 'question_id' => $validated['question_id']],
        array_merge($validated, ['answered_at' => now()])
    );

    // Score otomatis
    app(\App\Services\ScoringService::class)->scoreAnswer($answer);

    return response()->json(['success' => true, 'answered' => $sc->answers()->count()]);
})->middleware('throttle:test-answer');

// Cek jumlah jawaban (untuk progress indicator)
Route::get('/test/progress/{token}', function (string $token) {
    $sc = \App\Models\SessionCandidate::where('invitation_token', $token)->first();
    if (!$sc) return response()->json(['error' => 'Token tidak valid'], 404);

    $total    = $sc->session->package->total_questions;
    $answered = $sc->answers()->whereNotNull('answered_at')->count();

    return response()->json([
        'total'      => $total,
        'answered'   => $answered,
        'percentage' => $total > 0 ? round(($answered / $total) * 100) : 0,
    ]);
});
