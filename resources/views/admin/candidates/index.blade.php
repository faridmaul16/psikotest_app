@extends('layouts.admin')
@section('title', 'Kandidat')
@section('page-title', 'Daftar Kandidat')
@section('page-subtitle', 'Semua peserta yang terdaftar dalam sesi psikotes')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:8px;">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-input" style="width:260px;" placeholder="Cari nama atau email...">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>
    <div style="font-size:14px;color:#64748B;">
        Total: <strong>{{ $candidates->total() }}</strong> kandidat
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kandidat</th>
                    <th>Sesi Diikuti</th>
                    <th>Terakhir Tes</th>
                    <th>Rata-rata Nilai</th>
                    <th>Status Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($candidates as $candidate)
                @php
                    $latestSc     = $candidate->sessionCandidates->first();
                    $avgScore     = $candidate->sessionCandidates
                        ->filter(fn($sc) => $sc->result)
                        ->avg(fn($sc) => $sc->result->percentage);
                    $totalSessions = $candidate->sessionCandidates->count();
                @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3B82F6,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($candidate->name,0,2)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;color:#1E293B;">{{ $candidate->name }}</div>
                                <div style="font-size:12px;color:#94A3B8;">{{ $candidate->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $totalSessions }}</div>
                        <div style="font-size:12px;color:#94A3B8;">sesi</div>
                    </td>
                    <td>
                        @if($latestSc)
                        <div style="font-size:13px;color:#1E293B;">{{ $latestSc->session->session_name ?? '-' }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $latestSc->created_at->format('d M Y') }}</div>
                        @else
                        <span style="color:#CBD5E1;">—</span>
                        @endif
                    </td>
                    <td>
                        @if($avgScore !== null)
                        <div style="font-size:18px;font-weight:800;color:{{ $avgScore >= 60 ? '#059669' : '#DC2626' }};">
                            {{ number_format($avgScore, 0) }}%
                        </div>
                        @else
                        <span style="color:#CBD5E1;">—</span>
                        @endif
                    </td>
                    <td>
                        @php $s = $latestSc?->status ?? 'invited'; @endphp
                        @php $statusMap = [
                            'invited'      => ['badge-blue',   'Diundang'],
                            'confirmed'    => ['badge-purple', 'Konfirmasi'],
                            'in_progress'  => ['badge-yellow', 'Mengerjakan'],
                            'completed'    => ['badge-green',  'Selesai'],
                            'absent'       => ['badge-gray',   'Absen'],
                            'disqualified' => ['badge-red',    'DQ'],
                        ]; @endphp
                        <span class="badge {{ $statusMap[$s][0] ?? 'badge-gray' }}">
                            {{ $statusMap[$s][1] ?? $s }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.candidates.show', $candidate) }}"
                           class="btn btn-secondary" style="padding:6px 12px;font-size:12px;">
                           Lihat Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:60px;color:#94A3B8;">
                        Belum ada kandidat terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 24px;border-top:1px solid #F1F5F9;">
        {{ $candidates->withQueryString()->links() }}
    </div>
</div>
@endsection
