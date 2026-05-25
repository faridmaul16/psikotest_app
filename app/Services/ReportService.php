<?php

namespace App\Services;

use App\Models\TestSession;
use App\Models\TestResult;
use App\Models\SessionCandidate;
use Illuminate\Support\Collection;

class ReportService
{
    /**
     * Laporan ringkasan sesi
     */
    public function sessionSummary(TestSession $session): array
    {
        $candidates = $session->candidates()->with(['result', 'candidate'])->get();

        $completed  = $candidates->where('status', 'completed');
        $withResults= $completed->filter(fn($c) => $c->result);

        $avgScore   = $withResults->avg(fn($c) => $c->result?->percentage ?? 0);
        $passCount  = $withResults->filter(fn($c) => $c->result?->is_passed)->count();

        $distribution = [
            'highly_recommended' => $withResults->filter(fn($c) => $c->result?->recommendation === 'highly_recommended')->count(),
            'recommended'        => $withResults->filter(fn($c) => $c->result?->recommendation === 'recommended')->count(),
            'consider'           => $withResults->filter(fn($c) => $c->result?->recommendation === 'consider')->count(),
            'not_recommended'    => $withResults->filter(fn($c) => $c->result?->recommendation === 'not_recommended')->count(),
        ];

        return [
            'session'              => $session,
            'total_invited'        => $candidates->count(),
            'total_completed'      => $completed->count(),
            'completion_rate'      => $candidates->count() > 0
                ? round(($completed->count() / $candidates->count()) * 100, 1)
                : 0,
            'average_score'        => round($avgScore, 1),
            'pass_count'           => $passCount,
            'pass_rate'            => $completed->count() > 0
                ? round(($passCount / $completed->count()) * 100, 1)
                : 0,
            'recommendation_dist'  => $distribution,
            'top_candidates'       => $withResults
                ->sortByDesc(fn($c) => $c->result?->percentage)
                ->take(10)
                ->values(),
        ];
    }

    /**
     * Laporan detail kandidat
     */
    public function candidateDetail(SessionCandidate $sc): array
    {
        $result  = $sc->result;
        $answers = $sc->answers()->with(['question.category', 'selectedOption'])->get();

        $categoryBreakdown = [];
        if ($result?->category_scores) {
            foreach ($result->category_scores as $code => $data) {
                $catAnswers = $answers->filter(
                    fn($a) => $a->question
                        && $a->question->category
                        && $a->question->category->code === $code
                );
                $categoryBreakdown[$code] = array_merge($data, [
                    'answered'  => $catAnswers->whereNotNull('selected_option_id')->count(),
                    'correct'   => $catAnswers->where('is_correct', true)->count(),
                    'questions' => $catAnswers->count(),
                ]);
            }
        }

        return [
            'session_candidate'  => $sc,
            'candidate'          => $sc->candidate,
            'session'            => $sc->session,
            'result'             => $result,
            'answers'            => $answers,
            'category_breakdown' => $categoryBreakdown,
            'elapsed_minutes'    => $sc->elapsed_minutes,
        ];
    }
}