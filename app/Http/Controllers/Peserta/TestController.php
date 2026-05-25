<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\SessionCandidate;
use App\Models\CandidateAnswer;
use App\Models\Question;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TestController extends Controller
{
    public function __construct(private ScoringService $scoringService)
    {
        // No auth middleware - akses via token undangan
    }

    /**
     * Halaman awal test via token undangan
     */
    public function start(string $token)
    {
        $sc = SessionCandidate::where('invitation_token', $token)
            ->with(['session.package.sections.category', 'candidate'])
            ->firstOrFail();

        // Validasi token
        if ($sc->status === 'completed') {
            return view('peserta.test.completed', compact('sc'));
        }
        if ($sc->status === 'disqualified') {
            return view('peserta.test.disqualified', compact('sc'));
        }

        $session = $sc->session;
        if ($session->status === 'cancelled') {
            return view('peserta.test.cancelled');
        }

        $now = now();
        if ($now->lt($session->start_datetime)) {
            return view('peserta.test.not-started', compact('session'));
        }
        if ($now->gt($session->end_datetime)) {
            return view('peserta.test.expired', compact('session'));
        }

        return view('peserta.test.intro', compact('sc'));
    }

    /**
     * Mulai mengerjakan test
     */
    public function begin(Request $request, string $token)
    {
        $sc = SessionCandidate::where('invitation_token', $token)
            ->with(['session.package.sections.category'])
            ->firstOrFail();

        if ($sc->status === 'completed') {
            return redirect()->route('peserta.test.start', $token);
        }

        // Tandai mulai
        $sc->update([
            'status'     => 'in_progress',
            'started_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Generate soal dari package
        $questions = $this->generateQuestions($sc);

        // Simpan soal ke session
        Session::put("test_{$token}_questions", $questions->pluck('id')->toArray());
        Session::put("test_{$token}_start", now()->timestamp);

        return redirect()->route('peserta.test.question', [$token, 1]);
    }

    /**
     * Tampilkan soal ke-N
     */
    public function question(string $token, int $number)
    {
        $sc          = SessionCandidate::where('invitation_token', $token)->firstOrFail();
        $questionIds = Session::get("test_{$token}_questions", []);

        if (empty($questionIds) || $number < 1 || $number > count($questionIds)) {
            return redirect()->route('peserta.test.start', $token);
        }

        $question    = Question::with('options')->findOrFail($questionIds[$number - 1]);
        $totalQ      = count($questionIds);
        $startTime   = Session::get("test_{$token}_start");
        $package     = $sc->session->package;
        $remainingSeconds = max(0, ($package->total_duration * 60) - (now()->timestamp - $startTime));

        // Jawaban yang sudah ada
        $existingAnswer = $sc->answers()->where('question_id', $question->id)->first();

        return view('peserta.test.question', compact(
            'sc', 'question', 'number', 'totalQ',
            'remainingSeconds', 'existingAnswer'
        ));
    }

    /**
     * Simpan jawaban dan lanjut ke soal berikutnya
     */
    public function answer(Request $request, string $token, int $number)
    {
        $sc          = SessionCandidate::where('invitation_token', $token)->firstOrFail();
        $questionIds = Session::get("test_{$token}_questions", []);
        $questionId  = $questionIds[$number - 1] ?? null;

        if (!$questionId) {
            return response()->json(['error' => 'Invalid question'], 400);
        }

        $question = Question::find($questionId);

        // Simpan/update jawaban
        // 1. Simpan jawaban umum dulu
        $answer = CandidateAnswer::updateOrCreate(
            [
                'session_candidate_id' => $sc->id,
                'question_id'          => $questionId,
            ],
            [
                'selected_option_id' => $request->option_id,
                'essay_answer'       => $request->essay_answer,
                'likert_value'       => $request->likert_value,
                'time_spent'         => $request->time_spent,
                'answered_at'        => now(),
            ]
        );

        // 2. Score sesuai tipe soal
        if ($question->question_type === 'disc_matrix') {
            // Simpan pilihan P dan K — ke kolom khusus DAN ke essay_answer (JSON untuk scoring)
            $answer->update([
                'disc_p_option_id' => $request->disc_p,
                'disc_k_option_id' => $request->disc_k,
                'essay_answer'     => json_encode([
                    'p' => $request->disc_p,
                    'k' => $request->disc_k,
                ]),
            ]);
            $this->scoringService->scoreDISCAnswer($answer->fresh());
        } else {
            $this->scoringService->scoreAnswer($answer);
        }
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        $nextNumber = $number + 1;
        if ($nextNumber <= count($questionIds)) {
            return redirect()->route('peserta.test.question', [$token, $nextNumber]);
        }

        return redirect()->route('peserta.test.finish', $token);
    }

    /**
     * Submit tes (selesai)
     */
    public function finish(Request $request, string $token)
    {
        $sc = SessionCandidate::where('invitation_token', $token)
            ->with('session.package')
            ->firstOrFail();

        if ($sc->status !== 'in_progress') {
            return redirect()->route('peserta.test.start', $token);
        }

        // Hitung & simpan hasil
        $result = $this->scoringService->calculateAndSave($sc);

        // Update status kandidat
        $sc->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);

        // Bersihkan session
        Session::forget(["test_{$token}_questions", "test_{$token}_start"]);

        return redirect()->route('peserta.test.result', $token);
    }

    /**
     * Halaman hasil test (jika diizinkan HR)
     */
    public function result(string $token)
    {
        $sc = SessionCandidate::where('invitation_token', $token)
            ->with(['session.package', 'candidate', 'answers'])
            ->firstOrFail();

        // Tidak expose result ke kandidat — penilaian dilakukan admin
        return view('peserta.test.result', compact('sc'));
    }

    /**
     * AJAX: Catat tab switching (anti-cheat)
     */
    public function tabSwitch(Request $request, string $token)
    {
        $sc = SessionCandidate::where('invitation_token', $token)->firstOrFail();

        // Jangan proses jika tes sudah selesai atau sudah disqualified
        if (in_array($sc->status, ['completed', 'disqualified'])) {
            return response()->json(['count' => $sc->tab_switch_count ?? 0]);
        }

        $sc->increment('tab_switch_count');

        // Diskualifikasi jika lebih dari 5x
        if ($sc->tab_switch_count >= 5) {
            $sc->update([
                'status' => 'disqualified',
                'notes'  => 'Auto-disqualified: tab switching',
            ]);
        }

        return response()->json(['count' => $sc->tab_switch_count]);
    }

    /**
     * Generate soal dari package
     */
    private function generateQuestions(SessionCandidate $sc)
    {
        $package   = $sc->session->package;
        $allQIds   = collect();

        foreach ($package->sections as $section) {
            $query = Question::where('category_id', $section->category_id)
                ->where('is_active', true);

            if ($package->randomize_questions) {
                $query->inRandomOrder();
            } else {
                $query->orderBy('sort_order');
            }

            $questions = $query->take($section->question_count)->get();
            $allQIds = $allQIds->merge($questions);
        }

        return $allQIds;
    }
}