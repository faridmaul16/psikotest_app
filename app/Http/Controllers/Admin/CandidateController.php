<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TestResult;
use App\Models\SessionCandidate;
use App\Services\ReportService;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function __construct(private ReportService $reportService)
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $candidates = User::where('role', 'candidate')
            ->with(['sessionCandidates.result'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.candidates.index', compact('candidates'));
    }

    public function show(User $candidate)
    {
        $history = $candidate->sessionCandidates()
            ->with(['session.package', 'result'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.candidates.show', compact('candidate', 'history'));
    }

    public function resultDetail(SessionCandidate $sessionCandidate)
    {
        $detail = $this->reportService->candidateDetail($sessionCandidate);
        return view('admin.candidates.result-detail', $detail);
    }

    public function updateResult(Request $request, TestResult $result)
    {
        $request->validate([
            'recommendation' => 'nullable|in:highly_recommended,recommended,consider,not_recommended',
            'hr_notes'       => 'nullable|string',
            'strengths'      => 'nullable|string',
            'weaknesses'     => 'nullable|string',
            'is_published'   => 'boolean',
        ]);

        $result->update([
            ...$request->only(['recommendation', 'hr_notes', 'strengths', 'weaknesses', 'is_published']),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Catatan hasil berhasil disimpan!');
    }

    public function disqualify(SessionCandidate $sessionCandidate, Request $request)
    {
        $sessionCandidate->update([
            'status' => 'disqualified',
            'notes'  => $request->reason,
        ]);

        return back()->with('success', 'Kandidat berhasil didiskualifikasi.');
    }
}
