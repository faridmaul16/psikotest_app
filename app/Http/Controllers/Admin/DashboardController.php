<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestSession;
use App\Models\TestPackage;
use App\Models\User;
use App\Models\Question;
use App\Models\TestResult;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $stats = [
            'total_sessions'    => TestSession::count(),
            'active_sessions'   => TestSession::where('status', 'ongoing')->count(),
            'total_candidates'  => User::where('role', 'candidate')->count(),
            'total_questions'   => Question::where('is_active', true)->count(),
            'total_packages'    => TestPackage::where('is_active', true)->count(),
            'completed_today'   => TestResult::whereDate('created_at', today())->count(),
        ];

        $recentSessions = TestSession::with(['package', 'creator'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentResults = TestResult::with(['sessionCandidate.candidate', 'sessionCandidate.session'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Statistik 7 hari terakhir
        $weeklyStats = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'       => $date->format('d M'),
                'candidates' => TestResult::whereDate('created_at', $date)->count(),
                'passed'     => TestResult::whereDate('created_at', $date)->where('is_passed', true)->count(),
            ];
        });

        return view('admin.dashboard', compact(
            'stats', 'recentSessions', 'recentResults', 'weeklyStats'
        ));
    }
}