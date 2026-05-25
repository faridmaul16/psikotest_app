<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestSession;
use App\Models\TestPackage;
use App\Models\SessionCandidate;
use App\Models\User;
use App\Services\InvitationService;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SessionReportExport;
use Carbon\Carbon;

class SessionController extends Controller
{
    public function __construct(
        private InvitationService $invitationService,
        private ReportService $reportService,
    ) {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $sessions = TestSession::with(['package', 'creator'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('session_name', 'like', "%{$request->search}%"))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $packages = TestPackage::where('is_active', true)->get();
        return view('admin.sessions.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id'       => 'required|exists:test_packages,id',
            'session_name'     => 'required|string|max:255',
            'position_applied' => 'required|string',
            'department'       => 'required|string',
            'start_datetime'   => 'required|date',
            'end_datetime'     => 'required|date|after:start_datetime',
            'max_candidates'   => 'nullable|integer|min:1',
        ], [
            'start_datetime.after' => 'Tanggal mulai harus lebih besar dari waktu sekarang.',
            'end_datetime.after'   => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $session = TestSession::create([
            ...$request->only([
                'package_id', 'session_name', 'description',
                'position_applied', 'department',
                'start_datetime', 'end_datetime',
                'max_candidates', 'proctor_name', 'instructions',
            ]),
            'session_code' => 'SES-' . strtoupper(Str::random(8)),
            'status'       => 'draft',
            'created_by'   => auth()->id(),
        ]);

        return redirect()->route('admin.sessions.show', $session)
            ->with('success', 'Sesi berhasil dibuat!');
    }

    public function show(TestSession $session)
    {
        $session->load(['package.sections.category', 'candidates.candidate', 'candidates.result']);

        $summary = $this->reportService->sessionSummary($session);

        return view('admin.sessions.show', compact('session', 'summary'));
    }

    public function publish(TestSession $session)
    {
        $session->update(['status' => 'published']);
        return back()->with('success', 'Sesi berhasil dipublikasikan!');
    }

    public function cancel(TestSession $session)
    {
        $session->update(['status' => 'cancelled']);
        return back()->with('success', 'Sesi berhasil dibatalkan.');
    }

    public function invite(Request $request, TestSession $session)
    {
        $request->validate([
            'candidates'         => 'required|array|min:1',
            'candidates.*.name'  => 'required|string',
            'candidates.*.email' => 'required|email',
        ]);

        $result = $this->invitationService->inviteBulk($session, $request->candidates);

        return back()->with('success', "Berhasil mengundang {$result['success']} kandidat.");
    }

    public function sendReminders(TestSession $session)
    {
        $count = $this->invitationService->sendReminders($session);
        return back()->with('success', "Pengingat berhasil dikirim ke {$count} kandidat.");
    }

    public function report(TestSession $session)
    {
        $summary = $this->reportService->sessionSummary($session);
        return view('admin.sessions.report', compact('session', 'summary'));
    }

    public function exportReport(TestSession $session)
    {
        // Export Excel menggunakan maatwebsite/excel
        return Excel::download(new SessionReportExport($session), "laporan-{$session->session_code}.xlsx");
        // return back()->with('info', 'Export sedang diproses.');
    }
}