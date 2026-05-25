@extends('layouts.admin')
@section('title', 'Laporan')
@section('page-title', 'Laporan Rekrutmen')
@section('page-subtitle', 'Analisis hasil psikotes semua kandidat')

@section('content')

{{-- Overall stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="stat-card blue">
        <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;margin-bottom:8px;">Total Hasil</div>
        <div style="font-size:32px;font-weight:800;color:#1E293B;">{{ $overallStats['total_results'] }}</div>
        <div style="font-size:12px;color:#94A3B8;">peserta selesai</div>
    </div>
    <div class="stat-card green">
        <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;margin-bottom:8px;">Lulus</div>
        <div style="font-size:32px;font-weight:800;color:#059669;">{{ $overallStats['total_passed'] }}</div>
        <div style="font-size:12px;color:#94A3B8;">
            {{ $overallStats['total_results'] > 0 ? round(($overallStats['total_passed']/$overallStats['total_results'])*100,1) : 0 }}% dari total
        </div>
    </div>
    <div class="stat-card purple">
        <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;margin-bottom:8px;">Rata-rata Nilai</div>
        <div style="font-size:32px;font-weight:800;color:#8B5CF6;">{{ $overallStats['avg_score'] }}%</div>
        <div style="font-size:12px;color:#94A3B8;">semua peserta</div>
    </div>
    <div class="stat-card amber">
        <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;margin-bottom:8px;">Sangat Direkomendasikan</div>
        <div style="font-size:32px;font-weight:800;color:#D97706;">{{ $overallStats['highly_recommended'] }}</div>
        <div style="font-size:12px;color:#94A3B8;">kandidat terbaik</div>
    </div>
</div>

{{-- Filter --}}
<div class="card" style="margin-bottom:20px;">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
        <div>
            <label class="form-label">Filter Sesi</label>
            <select name="session_id" class="form-input" style="width:220px;">
                <option value="">Semua Sesi</option>
                @foreach($sessions as $sess)
                <option value="{{ $sess->id }}" {{ request('session_id')==$sess->id?'selected':'' }}>
                    {{ $sess->session_name }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Rekomendasi</label>
            <select name="recommendation" class="form-input" style="width:200px;">
                <option value="">Semua</option>
                <option value="highly_recommended" {{ request('recommendation')==='highly_recommended'?'selected':'' }}>⭐ Sangat Direkomendasikan</option>
                <option value="recommended"        {{ request('recommendation')==='recommended'?'selected':'' }}>👍 Direkomendasikan</option>
                <option value="consider"           {{ request('recommendation')==='consider'?'selected':'' }}>🤔 Pertimbangkan</option>
                <option value="not_recommended"    {{ request('recommendation')==='not_recommended'?'selected':'' }}>❌ Tidak Direkomendasikan</option>
            </select>
        </div>
        <div>
            <label class="form-label">Status Kelulusan</label>
            <select name="passed" class="form-input" style="width:150px;">
                <option value="">Semua</option>
                <option value="1" {{ request('passed')==='1'?'selected':'' }}>Lulus</option>
                <option value="0" {{ request('passed')==='0'?'selected':'' }}>Tidak Lulus</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Reset</a>
        <a href="{{ route('admin.reports.export', request()->all()) }}" class="btn btn-success">⬇ Export Excel</a>
    </form>
</div>

{{-- Results table --}}
<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kandidat</th>
                    <th>Sesi / Posisi</th>
                    <th>Nilai</th>
                    <th>Kategori</th>
                    <th>Rekomendasi</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $result)
                @php $sc = $result->sessionCandidate; @endphp
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3B82F6,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:12px;flex-shrink:0;">
                                {{ strtoupper(substr($sc->candidate->name ?? '?', 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;color:#1E293B;font-size:14px;">{{ $sc->candidate->name }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $sc->candidate->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:13px;font-weight:600;color:#1E293B;">{{ $sc->session->session_name }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $sc->session->position_applied }}</div>
                    </td>
                    <td>
                        <div style="font-size:20px;font-weight:800;color:{{ $result->is_passed ? '#059669' : '#DC2626' }};">
                            {{ number_format($result->percentage, 0) }}%
                        </div>
                        <div style="font-size:11px;color:#94A3B8;">{{ $result->total_score }}/{{ $result->max_score }} poin</div>
                    </td>
                    <td>
                        @if($result->category_scores)
                        @foreach(array_slice($result->category_scores, 0, 3) as $code => $data)
                        <div style="font-size:11px;color:#64748B;margin-bottom:2px;">
                            {{ $code }}: <strong>{{ $data['percentage'] }}%</strong>
                        </div>
                        @endforeach
                        @endif
                    </td>
                    <td>
                        @if($result->recommendation)
                        @php $recMap = [
                            'highly_recommended' => ['badge-green',  '⭐ Sangat Direkomendasikan'],
                            'recommended'        => ['badge-blue',   '👍 Direkomendasikan'],
                            'consider'           => ['badge-yellow', '🤔 Pertimbangkan'],
                            'not_recommended'    => ['badge-red',    '❌ Tidak Direkomendasikan'],
                        ]; @endphp
                        <span class="badge {{ $recMap[$result->recommendation][0] }}">
                            {{ $recMap[$result->recommendation][1] }}
                        </span>
                        @else
                        <span style="color:#CBD5E1;font-size:13px;">Belum direview</span>
                        @endif
                    </td>
                    <td style="font-size:12px;color:#64748B;">
                        {{ $result->created_at->format('d M Y') }}<br>
                        {{ $result->created_at->format('H:i') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.candidates.result', $sc) }}"
                           class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">
                           Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;">
                        Belum ada data hasil. Coba ubah filter pencarian.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 24px;border-top:1px solid #F1F5F9;">
        {{ $results->withQueryString()->links() }}
    </div>
</div>
@endsection
