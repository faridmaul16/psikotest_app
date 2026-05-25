@extends('layouts.admin')
@section('title', $package->name)
@section('page-title', $package->name)
@section('page-subtitle', 'Detail paket tes · ' . $package->code)

@section('content')
<div style="display:flex;gap:10px;margin-bottom:20px;">
    <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">← Kembali</a>
    <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-primary">✏️ Edit Paket</a>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;">
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Sections detail --}}
        <div class="card">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">📂 Bagian Tes</h3>
            @foreach($package->sections as $section)
            <div style="padding:16px;border:1px solid #E2E8F0;border-radius:14px;margin-bottom:12px;">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                    <div style="width:12px;height:12px;border-radius:50%;background:{{ $section->category->color }};"></div>
                    <div style="font-size:16px;font-weight:700;color:#1E293B;">{{ $section->category->name }}</div>
                    <span style="margin-left:auto;background:{{ $section->category->color }}15;color:{{ $section->category->color }};
                                 padding:3px 10px;border-radius:100px;font-size:12px;font-weight:700;">
                        {{ $section->category->code }}
                    </span>
                </div>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
                    <div style="text-align:center;padding:10px;background:#F8FAFC;border-radius:10px;">
                        <div style="font-size:20px;font-weight:800;color:#3B82F6;">{{ $section->question_count }}</div>
                        <div style="font-size:11px;color:#94A3B8;">Soal Diambil</div>
                    </div>
                    <div style="text-align:center;padding:10px;background:#F8FAFC;border-radius:10px;">
                        <div style="font-size:20px;font-weight:800;color:#8B5CF6;">{{ $section->duration }}'</div>
                        <div style="font-size:11px;color:#94A3B8;">Durasi</div>
                    </div>
                    <div style="text-align:center;padding:10px;background:#F8FAFC;border-radius:10px;">
                        <div style="font-size:20px;font-weight:800;color:#10B981;">
                            {{ $section->category->activeQuestions->count() }}
                        </div>
                        <div style="font-size:11px;color:#94A3B8;">Soal Tersedia</div>
                    </div>
                </div>
                <div style="margin-top:10px;">
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:#94A3B8;margin-bottom:4px;">
                        <span>Ketersediaan Soal</span>
                        <span>{{ $section->question_count }}/{{ $section->category->activeQuestions->count() }}</span>
                    </div>
                    @php $avail = $section->category->activeQuestions->count(); @endphp
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width:{{ $avail > 0 ? min(100, ($section->question_count/$avail)*100) : 0 }}%;
                             background:{{ $section->question_count <= $avail ? 'linear-gradient(90deg,#10B981,#34D399)' : 'linear-gradient(90deg,#EF4444,#F87171)' }};"></div>
                    </div>
                    @if($section->question_count > $avail)
                    <div style="color:#DC2626;font-size:12px;margin-top:4px;">
                        ⚠️ Jumlah soal melebihi bank soal yang tersedia!
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Sessions using this package --}}
        <div class="card">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;">📅 Sesi yang Menggunakan Paket Ini</h3>
            @forelse($package->sessions as $session)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #F8FAFC;">
                <div style="flex:1;">
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $session->session_name }}</div>
                    <div style="font-size:12px;color:#94A3B8;">{{ $session->start_datetime->format('d M Y') }} · {{ $session->position_applied }}</div>
                </div>
                @php $s = $session->status; @endphp
                <span class="badge {{ $s==='ongoing'?'badge-green':($s==='completed'?'badge-purple':($s==='published'?'badge-blue':'badge-gray')) }}">
                    {{ ucfirst($s) }}
                </span>
                <a href="{{ route('admin.sessions.show', $session) }}" class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Detail</a>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:#94A3B8;font-size:14px;">
                Belum ada sesi yang menggunakan paket ini.
            </div>
            @endforelse
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:16px;">📊 Ringkasan</h3>
            <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Kode</span>
                    <span style="font-size:13px;font-weight:700;font-family:'DM Mono',monospace;color:#1E293B;">{{ $package->code }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Total Soal</span>
                    <span style="font-size:15px;font-weight:800;color:#3B82F6;">{{ $package->total_questions }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Total Durasi</span>
                    <span style="font-size:15px;font-weight:800;color:#8B5CF6;">{{ $package->total_duration }} menit</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Nilai Lulus</span>
                    <span style="font-size:15px;font-weight:800;color:#10B981;">{{ $package->passing_score }}%</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Jumlah Sesi</span>
                    <span style="font-size:15px;font-weight:800;color:#F59E0B;">{{ $package->sessions->count() }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Acak Soal</span>
                    <span style="font-size:13px;font-weight:600;color:{{ $package->randomize_questions ? '#059669' : '#64748B' }};">
                        {{ $package->randomize_questions ? '✓ Ya' : '✗ Tidak' }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Tampilkan Hasil</span>
                    <span style="font-size:13px;font-weight:600;color:{{ $package->show_result_to_candidate ? '#059669' : '#64748B' }};">
                        {{ $package->show_result_to_candidate ? '✓ Ya' : '✗ Tidak' }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Status</span>
                    <span class="badge {{ $package->is_active ? 'badge-green' : 'badge-gray' }}">
                        {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:#64748B;">Dibuat oleh</span>
                    <span style="font-size:13px;color:#1E293B;">{{ $package->creator->name }}</span>
                </div>
            </div>
        </div>

        {{-- Quick action --}}
        <a href="{{ route('admin.sessions.create', ['package_id' => $package->id]) }}"
           class="btn btn-primary" style="justify-content:center;">
            📅 Buat Sesi dengan Paket Ini
        </a>
    </div>
</div>
@endsection
