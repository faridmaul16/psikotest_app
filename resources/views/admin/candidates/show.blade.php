@extends('layouts.admin')
@section('title', $candidate->name)
@section('page-title', $candidate->name)
@section('page-subtitle', 'Profil dan riwayat psikotes kandidat')

@section('content')
<div style="display:flex;gap:10px;margin-bottom:20px;">
    <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;">

    {{-- Profile card --}}
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card" style="text-align:center;">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#3B82F6,#8B5CF6);
                         display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:28px;
                         margin:0 auto 16px;">
                {{ strtoupper(substr($candidate->name, 0, 2)) }}
            </div>
            <h2 style="font-size:18px;font-weight:800;color:#1E293B;margin-bottom:4px;">{{ $candidate->name }}</h2>
            <div style="font-size:13px;color:#94A3B8;margin-bottom:16px;">{{ $candidate->email }}</div>
            @if($candidate->phone)
            <div style="font-size:13px;color:#64748B;margin-bottom:8px;">📱 {{ $candidate->phone }}</div>
            @endif
            <span class="badge {{ $candidate->is_active ? 'badge-green' : 'badge-red' }}" style="margin:0 auto;">
                {{ $candidate->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        {{-- Stats --}}
        <div class="card">
            <h3 style="font-size:13px;font-weight:700;color:#64748B;text-transform:uppercase;margin-bottom:12px;">Statistik</h3>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Total Tes</span>
                    <span style="font-size:15px;font-weight:800;color:#3B82F6;">{{ $history->count() }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Tes Selesai</span>
                    <span style="font-size:15px;font-weight:800;color:#10B981;">
                        {{ $history->where('status','completed')->count() }}
                    </span>
                </div>
                @php
                    $avgScore = $history->filter(fn($h) => $h->result)->avg(fn($h) => $h->result->percentage);
                    $passCount = $history->filter(fn($h) => $h->result?->is_passed)->count();
                @endphp
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Rata-rata Nilai</span>
                    <span style="font-size:15px;font-weight:800;color:#8B5CF6;">
                        {{ $avgScore ? number_format($avgScore,1).'%' : '—' }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Jumlah Lulus</span>
                    <span style="font-size:15px;font-weight:800;color:#059669;">{{ $passCount }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Bergabung</span>
                    <span style="font-size:13px;color:#1E293B;">{{ $candidate->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Test history --}}
    <div>
        <div class="card">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">📋 Riwayat Psikotes</h3>

            @forelse($history as $sc)
            <div style="border:1px solid #E2E8F0;border-radius:16px;overflow:hidden;margin-bottom:14px;">
                {{-- Header --}}
                <div style="padding:16px 20px;background:#F8FAFC;border-bottom:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;">
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $sc->session->session_name }}</div>
                        <div style="font-size:12px;color:#94A3B8;margin-top:2px;">
                            {{ $sc->session->position_applied }} · {{ $sc->session->department }}
                        </div>
                    </div>
                    <div style="text-align:right;">
                        @if($sc->result)
                        <div style="font-size:24px;font-weight:800;color:{{ $sc->result->is_passed ? '#059669' : '#DC2626' }};">
                            {{ number_format($sc->result->percentage, 0) }}%
                        </div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $sc->result->is_passed ? 'Lulus' : 'Tidak Lulus' }}</div>
                        @else
                        @php $sMap = [
                            'invited'=>['badge-blue','Diundang'],
                            'in_progress'=>['badge-yellow','Mengerjakan'],
                            'completed'=>['badge-green','Selesai'],
                            'absent'=>['badge-gray','Absen'],
                            'disqualified'=>['badge-red','DQ'],
                        ]; @endphp
                        <span class="badge {{ $sMap[$sc->status][0] ?? 'badge-gray' }}">
                            {{ $sMap[$sc->status][1] ?? $sc->status }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Body --}}
                <div style="padding:16px 20px;display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                    <div>
                        <div style="font-size:11px;color:#94A3B8;text-transform:uppercase;font-weight:600;">Tanggal</div>
                        <div style="font-size:13px;font-weight:600;color:#1E293B;margin-top:3px;">
                            {{ $sc->session->start_datetime->format('d M Y') }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94A3B8;text-transform:uppercase;font-weight:600;">Durasi</div>
                        <div style="font-size:13px;font-weight:600;color:#1E293B;margin-top:3px;">
                            {{ $sc->elapsed_minutes ? $sc->elapsed_minutes.' menit' : '—' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94A3B8;text-transform:uppercase;font-weight:600;">Tab Switch</div>
                        <div style="font-size:13px;font-weight:600;color:{{ $sc->tab_switch_count>2?'#DC2626':'#1E293B' }};margin-top:3px;">
                            {{ $sc->tab_switch_count }}x {{ $sc->tab_switch_count>2?'⚠️':'' }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#94A3B8;text-transform:uppercase;font-weight:600;">Rekomendasi</div>
                        <div style="font-size:13px;font-weight:600;margin-top:3px;">
                            @if($sc->result?->recommendation)
                                @php $rec = $sc->result->recommendation; @endphp
                                <span style="color:{{ $rec==='highly_recommended'?'#059669':($rec==='recommended'?'#3B82F6':($rec==='consider'?'#D97706':'#DC2626')) }};">
                                    {{ $sc->result->recommendation_label }}
                                </span>
                            @else
                                <span style="color:#CBD5E1;">—</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($sc->result)
                {{-- Category scores mini --}}
                @if($sc->result->category_scores)
                <div style="padding:0 20px 14px;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @foreach($sc->result->category_scores as $code => $data)
                        <div style="padding:5px 10px;background:#F8FAFC;border-radius:8px;font-size:12px;">
                            <span style="color:#64748B;">{{ $code }}:</span>
                            <strong style="color:#3B82F6;"> {{ $data['percentage'] }}%</strong>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div style="padding:12px 20px;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;">
                    <a href="{{ route('admin.candidates.result', $sc) }}"
                       class="btn btn-secondary" style="font-size:12px;padding:6px 12px;">
                       Lihat Detail Lengkap →
                    </a>
                </div>
                @endif
            </div>
            @empty
            <div style="text-align:center;padding:48px;color:#94A3B8;">
                <svg style="margin:0 auto 12px;display:block;" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                </svg>
                Kandidat ini belum pernah mengikuti tes.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
