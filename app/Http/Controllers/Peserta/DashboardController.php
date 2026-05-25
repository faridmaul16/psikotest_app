<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $sessions = $user->sessionCandidates()
            ->with(['session.package', 'result'])
            ->orderByDesc('created_at')
            ->get();

        return view('peserta.dashboard', compact('sessions'));
    }
}
