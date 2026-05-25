<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ResultsExport;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        $sessions = TestSession::with(['package'])
            ->orderByDesc('start_datetime')->get();

        $results = TestResult::with([
                'sessionCandidate.candidate',
                'sessionCandidate.session.package'
            ])
            ->when($request->session_id, fn($q) => $q->whereHas(
                'sessionCandidate', fn($q2) => $q2->where('session_id', $request->session_id)
            ))
            ->when($request->recommendation, fn($q) => $q->where('recommendation', $request->recommendation))
            ->when($request->passed !== null, fn($q) => $q->where('is_passed', $request->passed === '1'))
            ->orderByDesc('created_at')
            ->paginate(20);

        $overallStats = [
            'total_results'      => TestResult::count(),
            'total_passed'       => TestResult::where('is_passed', true)->count(),
            'avg_score'          => round(TestResult::avg('percentage'), 1),
            'highly_recommended' => TestResult::where('recommendation', 'highly_recommended')->count(),
        ];

        return view('admin.reports.index', compact('sessions', 'results', 'overallStats'));
    }

    public function export(Request $request)
    {
        // Gunakan maatwebsite/excel untuk export
        return Excel::download(new ResultsExport($request->all()), 'laporan-rekrutmen.xlsx');
        // return back()->with('info', 'Fitur export sedang dikembangkan.');
    }
}