@extends('layouts.admin')
@section('title', 'Laporan Sesi')
@section('page-title', 'Laporan Sesi: ' . $session->session_name)
@section('page-subtitle', 'Analisis komprehensif hasil rekrutmen')

@section('content')
<div style="display:flex;gap:10px;margin-bottom:20px;">
    <a href="{{ route('admin.sessions.show', $session) }}" class="btn btn-secondary">← Kembali ke Sesi</a>
    <a href="{{ route('admin.sessions.export', $session) }}" class="btn btn-success">⬇ Export Excel</a>
    <button onclick="window.print()" class="btn btn-secondary">🖨 Cetak</button>
</div>

{{-- Summary stats --}}
<div style="display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-bottom:24px;">
    @foreach([
        ['label'=>'Diundang',   'value'=>$summary['total_invited'],     'color'=>'blue',   'icon'=>'👥'],
        ['label'=>'Selesai',    'value'=>$summary['total_completed'],   'color'=>'green',  'icon'=>'✅'],
        ['label'=>'Kehadiran',  'value'=>$summary['completion_rate'].'%','color'=>'purple', 'icon'=>'📊'],
        ['label'=>'Rata-rata',  'value'=>$summary['average_score'].'%', 'color'=>'amber',  'icon'=>'⭐'],
        ['label'=>'Lulus',      'value'=>$summary['pass_rate'].'%',     'color'=>'green',  'icon'=>'🎯'],
    ] as $stat)
    <div class="stat-card {{ $stat['color'] }}" style="text-align:center;">
        <div style="font-size:24px;margin-bottom:6px;">{{ $stat['icon'] }}</div>
        <div style="font-size:28px;font-weight:800;color:#1E293B;">{{ $stat['value'] }}</div>
        <div style="font-size:12px;color:#94A3B8;margin-top:2px;">{{ $stat['label'] }}</div>
    </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

    {{-- Recommendation distribution chart --}}
    <div class="card">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">Distribusi Rekomendasi</h3>
        <canvas id="recChart" height="220"></canvas>
        <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px;">
            @foreach([
                ['key'=>'highly_recommended','color'=>'#10B981','label'=>'⭐ Sangat Direkomendasikan'],
                ['key'=>'recommended',       'color'=>'#3B82F6','label'=>'👍 Direkomendasikan'],
                ['key'=>'consider',          'color'=>'#F59E0B','label'=>'🤔 Pertimbangkan'],
                ['key'=>'not_recommended',   'color'=>'#EF4444','label'=>'❌ Tidak Direkomendasikan'],
            ] as $item)
            @if(($summary['recommendation_dist'][$item['key']] ?? 0) > 0)
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:12px;height:12px;border-radius:3px;background:{{ $item['color'] }};flex-shrink:0;"></div>
                    <span style="font-size:13px;color:#475569;">{{ $item['label'] }}</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:80px;height:6px;background:#E2E8F0;border-radius:100px;overflow:hidden;">
                        <div style="height:100%;background:{{ $item['color'] }};border-radius:100px;
                                     width:{{ $summary['total_completed'] > 0 ? ($summary['recommendation_dist'][$item['key']]/$summary['total_completed'])*100 : 0 }}%;"></div>
                    </div>
                    <span style="font-size:14px;font-weight:800;color:{{ $item['color'] }};min-width:24px;text-align:right;">
                        {{ $summary['recommendation_dist'][$item['key']] }}
                    </span>
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>

    {{-- Score distribution --}}
    <div class="card">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">Distribusi Nilai</h3>
        <canvas id="scoreChart" height="220"></canvas>
    </div>
</div>

{{-- Top candidates --}}
<div class="card" style="margin-bottom:20px;">
    <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">🏆 Kandidat Terbaik</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kandidat</th>
                    <th>Nilai</th>
                    <th>Status</th>
                    <th>Rekomendasi</th>
                    <th>Selesai pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summary['top_candidates'] as $i => $sc)
                <tr>
                    <td>
                        <div style="width:28px;height:28px;border-radius:50%;
                                     background:{{ $i===0?'linear-gradient(135deg,#F59E0B,#FCD34D)':($i===1?'linear-gradient(135deg,#94A3B8,#CBD5E1)':($i===2?'linear-gradient(135deg,#D97706,#FBBF24)':'#F1F5F9')) }};
                                     display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;
                                     color:{{ $i<3?'white':'#64748B' }};">
                            {{ $i+1 }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:#1E293B;">{{ $sc->candidate->name }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $sc->candidate->email }}</div>
                    </td>
                    <td>
                        <div style="font-size:20px;font-weight:800;color:{{ $sc->result->is_passed?'#059669':'#DC2626' }};">
                            {{ number_format($sc->result->percentage, 0) }}%
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $sc->result->is_passed?'badge-green':'badge-red' }}">
                            {{ $sc->result->is_passed?'Lulus':'Tidak Lulus' }}
                        </span>
                    </td>
                    <td>
                        @if($sc->result->recommendation)
                        @php $recColors = [
                            'highly_recommended'=>'#059669',
                            'recommended'=>'#3B82F6',
                            'consider'=>'#D97706',
                            'not_recommended'=>'#DC2626'
                        ]; @endphp
                        <span style="font-size:13px;font-weight:600;color:{{ $recColors[$sc->result->recommendation] ?? '#64748B' }};">
                            {{ $sc->result->recommendation_label }}
                        </span>
                        @else — @endif
                    </td>
                    <td style="font-size:12px;color:#64748B;">
                        {{ $sc->completed_at?->format('H:i, d M') ?? '—' }}
                    </td>
                    <td>
                        <a href="{{ route('admin.candidates.result', $sc) }}"
                           class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Session info --}}
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px;">
    <div class="card">
        <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:14px;">📋 Detail Sesi</h3>
        @foreach([
            ['Nama Sesi',    $session->session_name],
            ['Kode',         $session->session_code],
            ['Paket Tes',    $session->package->name],
            ['Posisi',       $session->position_applied],
            ['Departemen',   $session->department],
            ['Jadwal Mulai', $session->start_datetime->format('d M Y H:i')],
            ['Jadwal Selesai',$session->end_datetime->format('d M Y H:i')],
            ['Nilai Lulus',  $session->package->passing_score.'%'],
        ] as [$label, $val])
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F8FAFC;">
            <span style="font-size:13px;color:#64748B;">{{ $label }}</span>
            <span style="font-size:13px;font-weight:600;color:#1E293B;text-align:right;max-width:200px;">{{ $val }}</span>
        </div>
        @endforeach
    </div>
    <div class="card">
        <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:14px;">📊 Ringkasan Penilaian</h3>
        @foreach([
            ['Total Diundang',    $summary['total_invited'],    '#3B82F6'],
            ['Total Hadir',       $summary['total_completed'],  '#10B981'],
            ['Tingkat Kehadiran', $summary['completion_rate'].'%', '#8B5CF6'],
            ['Nilai Tertinggi',   $summary['top_candidates']->first()?->result?->percentage.'%' ?? '—', '#059669'],
            ['Nilai Terendah',    $summary['top_candidates']->last()?->result?->percentage.'%' ?? '—', '#DC2626'],
            ['Rata-rata Nilai',   $summary['average_score'].'%', '#F59E0B'],
            ['Jumlah Lulus',      $summary['pass_count'], '#10B981'],
            ['Tingkat Kelulusan', $summary['pass_rate'].'%', '#3B82F6'],
        ] as [$label, $val, $color])
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F8FAFC;">
            <span style="font-size:13px;color:#64748B;">{{ $label }}</span>
            <span style="font-size:15px;font-weight:800;color:{{ $color }};">{{ $val }}</span>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Recommendation chart
    const recData = @json($summary['recommendation_dist']);
    new Chart(document.getElementById('recChart'), {
        type: 'doughnut',
        data: {
            labels: ['Sangat Direkomendasikan','Direkomendasikan','Pertimbangkan','Tidak Direkomendasikan'],
            datasets: [{
                data: [
                    recData.highly_recommended || 0,
                    recData.recommended        || 0,
                    recData.consider           || 0,
                    recData.not_recommended    || 0,
                ],
                backgroundColor: ['#10B981','#3B82F6','#F59E0B','#EF4444'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Score distribution
    const candidates = @json($summary['top_candidates']->map(fn($c) => [
        'name'  => $c->candidate->name,
        'score' => $c->result->percentage,
    ]));

    const labels = candidates.map(c => c.name.split(' ')[0]);
    const scores = candidates.map(c => c.score);

    new Chart(document.getElementById('scoreChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nilai (%)',
                data: scores,
                backgroundColor: scores.map(s => s >= 80 ? 'rgba(16,185,129,0.7)' : s >= 60 ? 'rgba(59,130,246,0.7)' : 'rgba(239,68,68,0.7)'),
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, max: 100, grid: { color: '#F1F5F9' } },
                x: { grid: { display: false }, ticks: { maxRotation: 45 } }
            }
        }
    });
</script>
@endpush
@endsection
