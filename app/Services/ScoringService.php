<?php

namespace App\Services;

use App\Models\SessionCandidate;
use App\Models\CandidateAnswer;
use App\Models\TestResult;

class ScoringService
{
    public function calculateAndSave(SessionCandidate $sessionCandidate): TestResult
    {
        $sessionCandidate->loadMissing([
            'session.package.sections.category',
        ]);

        $package = $sessionCandidate->session->package;
        $answers = $sessionCandidate->answers()
            ->with(['question.category', 'selectedOption'])
            ->get();

        $totalScore   = 0;
        $maxScore     = 0;
        $categoryData = [];

        foreach ($package->sections as $section) {
            $category    = $section->category;
            $catAnswers  = $answers->filter(
                fn($a) => $a->question && $a->question->category_id === $category->id
            );
            $catScore    = 0;
            $catMaxScore = 0;

            foreach ($catAnswers as $answer) {
                $catMaxScore += $answer->question->point;

                switch ($category->scoring_type) {
                    case 'correct_answer':
                        if ($answer->is_correct) {
                            $catScore += $answer->question->point;
                        }
                        break;

                    case 'weighted':
                    case 'opinion':
                        $catScore += (float) ($answer->score_earned ?? 0);
                        break;

                    case 'likert':
                        $catScore += (int) ($answer->likert_value ?? 0);
                        break;

                    case 'disc_matrix':  // ← TAMBAHKAN INI
                        $catScore += (float) ($answer->score_earned ?? 0);
                        break;
                }
            }

            $categoryData[$category->code] = [
                'name'       => $category->name,
                'score'      => round($catScore, 2),
                'max_score'  => $catMaxScore,
                'percentage' => $catMaxScore > 0
                    ? round(($catScore / $catMaxScore) * 100, 2)
                    : 0,
            ];

            $totalScore += $catScore;
            $maxScore   += $catMaxScore;
        }

        $percentage     = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0;
        $isPassed       = $percentage >= (float) ($package->passing_score ?? 60);
        $recommendation = $this->determineRecommendation($percentage);

        return TestResult::updateOrCreate(
            ['session_candidate_id' => $sessionCandidate->id],
            [
                'total_score'     => round($totalScore, 2),
                'max_score'       => round($maxScore, 2),
                'percentage'      => $percentage,
                'is_passed'       => $isPassed,
                'recommendation'  => $recommendation,
                'category_scores' => $categoryData,
            ]
        );
    }

    public function scoreAnswer(CandidateAnswer $answer): CandidateAnswer
    {
        $answer->loadMissing(['question', 'selectedOption']);

        $question = $answer->question;
        if (!$question) return $answer;

        switch ($question->question_type) {
            case 'multiple_choice':
            case 'true_false':
                $isCorrect = $answer->selectedOption?->is_correct ?? false;
                $answer->update([
                    'is_correct'   => $isCorrect,
                    'score_earned' => $isCorrect ? (int) $question->point : 0,
                ]);
                break;

            case 'opinion':
            case 'weighted':
                $answer->update([
                    'is_correct'   => null,
                    'score_earned' => (float) ($answer->selectedOption?->score_value ?? 0),
                ]);
                break;

            case 'disc_matrix':
                // Untuk DISC, kandidat memilih dua opsi: P (Paling) dan K (Kurang).
                // score_earned dihitung dari bobot P + bobot K opsi yang dipilih.
                // Data score_p & score_k tersimpan di dalam option_text (JSON).
                $scoreEarned = 0;
                if ($answer->selectedOption) {
                    $decoded = json_decode($answer->selectedOption->option_text, true) ?? [];
                    // Cek apakah ini jawaban P atau K dari kolom disc_choice
                    // disc_choice disimpan di CandidateAnswer lewat kolom essay_answer: json {p: optId, k: optId}
                }
                // Scoring DISC dilakukan secara khusus via scoreDISC()
                // scoreAnswer() untuk DISC sebaiknya dipanggil dari scoreDISCAnswers()
                break;

            case 'likert':
                $answer->update([
                    'is_correct'   => null,
                    'score_earned' => (int) ($answer->likert_value ?? 0),
                ]);
                break;

            default:
                // essay, matrix → penilaian manual
                break;
        }

        return $answer->fresh();
    }

    /**
     * Scoring khusus DISC Matrix.
     *
     * Kandidat memilih 1 opsi sebagai P (Paling) dan 1 opsi sebagai K (Kurang)
     * dari setiap soal disc_matrix. Data pilihan disimpan di essay_answer sebagai JSON:
     *   { "p": <option_id>, "k": <option_id> }
     *
     * Bobot masing-masing opsi tersimpan di option_text (JSON):
     *   { "text": "...", "score_p": 3, "score_k": 1 }
     *
     * Hasil akhir per soal: score_earned = score_p dari opsi P + score_k dari opsi K
     */
    public function scoreDISCAnswer(CandidateAnswer $answer): CandidateAnswer
    {
        $answer->loadMissing(['question.options']);

        $question = $answer->question;
        if (!$question || $question->question_type !== 'disc_matrix') {
            return $answer;
        }

        $choices = json_decode($answer->essay_answer ?? '{}', true);
        $pOptId  = $choices['p'] ?? null;
        $kOptId  = $choices['k'] ?? null;

        $scoreEarned = 0;

        if ($pOptId) {
            $pOpt    = $question->options->firstWhere('id', $pOptId);
            $pData   = json_decode($pOpt?->option_text ?? '{}', true);
            $scoreEarned += (float) ($pData['score_p'] ?? 0);
        }

        if ($kOptId) {
            $kOpt    = $question->options->firstWhere('id', $kOptId);
            $kData   = json_decode($kOpt?->option_text ?? '{}', true);
            $scoreEarned += (float) ($kData['score_k'] ?? 0);
        }

        $answer->update([
            'is_correct'   => null,
            'score_earned' => $scoreEarned,
        ]);

        return $answer->fresh();
    }

    private function determineRecommendation(float $percentage): string
    {
        return match(true) {
            $percentage >= 85 => 'highly_recommended',
            $percentage >= 70 => 'recommended',
            $percentage >= 60 => 'consider',
            default           => 'not_recommended',
        };
    }
}