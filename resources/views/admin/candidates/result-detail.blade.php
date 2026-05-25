@extends('layouts.admin')
@section('title', 'Hasil Kandidat')
@section('page-title', 'Detail Hasil Psikotes')
@section('page-subtitle', $session_candidate->candidate->name . ' — ' . $session_candidate->session->session_name)

@section('content')
<div style="display:flex;gap:12px;margin-bottom:20px;">
    <a href="{{ route('admin.sessions.show', $session_candidate->session) }}" class="btn btn-secondary">← Kembali ke Sesi</a>
    <a href="{{ route('admin.candidates.show', $session_candidate->candidate) }}" class="btn btn-secondary">Profil Kandidat</a>
    <button onclick="window.print()" class="btn btn-secondary">🖨 Cetak Laporan</button>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;">

    {{-- Left: Score breakdown + answers --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- Score header --}}
        <div class="card" style="background:linear-gradient(135deg,#1E3A8A,#3B82F6);color:white;border:none;">
            <div style="display:flex;align-items:center;gap:24px;">
                {{-- Donut --}}
                <div style="position:relative;width:100px;height:100px;flex-shrink:0;">
                    <svg width="100" height="100" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="10"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="white" stroke-width="10"
                                stroke-dasharray="{{ 2 * M_PI * 40 }}"
                                stroke-dashoffset="{{ 2 * M_PI * 40 * (1 - ($result->percentage ?? 0) / 100) }}"
                                stroke-linecap="round"
                                style="transform:rotate(-90deg);transform-origin:50% 50%;"/>
                    </svg>
                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;">
                        <div style="font-size:22px;font-weight:800;">{{ number_format($result->percentage ?? 0, 0) }}</div>
                        <div style="font-size:11px;opacity:0.8;">%</div>
                    </div>
                </div>

                <div style="flex:1;">
                    <h2 style="font-size:22px;font-weight:800;margin-bottom:4px;">{{ $candidate->name }}</h2>
                    <p style="opacity:0.8;font-size:14px;margin-bottom:12px;">{{ $candidate->email }}</p>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <span style="background:rgba(255,255,255,0.15);padding:4px 12px;border-radius:100px;font-size:13px;font-weight:600;">
                            {{ $result?->is_passed ? '✓ LULUS' : '✗ TIDAK LULUS' }}
                        </span>
                        <span style="background:rgba(255,255,255,0.15);padding:4px 12px;border-radius:100px;font-size:13px;font-weight:600;">
                            {{ $result?->total_score ?? 0 }} / {{ $result?->max_score ?? 0 }} poin
                        </span>
                        <span style="background:rgba(255,255,255,0.15);padding:4px 12px;border-radius:100px;font-size:13px;font-weight:600;">
                            ⏱ {{ $elapsed_minutes }} menit
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Category breakdown --}}
        @if($result?->category_scores)
        <div class="card">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">📊 Skor per Kategori</h3>
            @foreach($category_breakdown as $code => $data)
            <div style="margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <div>
                        <div style="font-size:15px;font-weight:700;color:#1E293B;">{{ $data['name'] }}</div>
                        <div style="font-size:12px;color:#94A3B8;">
                            {{ $data['answered'] ?? 0 }} dijawab ·
                            {{ $data['correct'] ?? 0 }} benar ·
                            {{ $data['questions'] ?? 0 }} total soal
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:22px;font-weight:800;color:#3B82F6;">{{ $data['percentage'] }}%</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $data['score'] }}/{{ $data['max_score'] }}</div>
                    </div>
                </div>
                <div style="height:10px;background:#E2E8F0;border-radius:100px;overflow:hidden;">
                    <div style="height:100%;width:{{ $data['percentage'] }}%;border-radius:100px;
                                background:{{ $data['percentage'] >= 80 ? 'linear-gradient(90deg,#10B981,#34D399)' :
                                             ($data['percentage'] >= 60 ? 'linear-gradient(90deg,#3B82F6,#60A5FA)' :
                                              'linear-gradient(90deg,#F59E0B,#FCD34D)') }};"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Answer detail --}}
        <div class="card">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;">📋 Detail Jawaban</h3>
            @foreach($answers as $i => $answer)
            <div style="padding:16px;border:1.5px solid {{ $answer->is_correct ? '#A7F3D0' : '#FECACA' }};
                        border-radius:14px;margin-bottom:12px;background:{{ $answer->is_correct ? '#F0FDF4' : '#FFF5F5' }};">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="background:{{ $answer->is_correct ? '#D1FAE5' : '#FEE2E2' }};
                                     color:{{ $answer->is_correct ? '#065F46' : '#991B1B' }};
                                     font-weight:700;font-size:12px;padding:3px 10px;border-radius:100px;">
                            {{ $answer->is_correct ? '✓ Benar' : '✗ Salah' }}
                        </span>
                        <span style="font-size:12px;color:#94A3B8;">
                            {{ $answer->question->category->name }} · {{ $answer->time_spent ?? 0 }}s
                        </span>
                    </div>
                    <span style="font-weight:800;font-size:14px;color:#3B82F6;">+{{ $answer->score_earned }}</span>
                </div>
                <p style="font-size:14px;color:#1E293B;margin-bottom:10px;line-height:1.5;">
                    <strong>Q{{ $i+1 }}:</strong> {{ $answer->question->question_text }}
                </p>
                <div style="font-size:13px;color:#475569;">
                    <strong>Jawaban:</strong>
                    @if($answer->selectedOption)
                        {{ $answer->selectedOption->option_label }}. {{ $answer->selectedOption->option_text }}
                    @elseif($answer->essay_answer)
                        <em>{{ Str::limit($answer->essay_answer, 150) }}</em>
                    @elseif($answer->likert_value)
                        Skala {{ $answer->likert_value }} / 5
                    @else
                        <em style="color:#CBD5E1;">Tidak dijawab</em>
                    @endif
                </div>
                @if(!$answer->is_correct && $answer->question->correctOption)
                <div style="font-size:13px;color:#059669;margin-top:6px;">
                    <strong>Jawaban Benar:</strong>
                    {{ $answer->question->correctOption->option_label }}.
                    {{ $answer->question->correctOption->option_text }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Right: HR notes + recommendation --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Recommendation form --}}
        <div class="card">
            <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:16px;">🏷 Rekomendasi HR</h3>
            @if($result)
            <form method="POST" action="{{ route('admin.candidates.result.update', $result) }}">
                @csrf @method('PUT')

                <div style="margin-bottom:14px;">
                    <label class="form-label">Rekomendasi</label>
                    <select name="recommendation" class="form-input">
                        <option value="">-- Pilih --</option>
                        <option value="highly_recommended" {{ $result->recommendation==='highly_recommended'?'selected':'' }}>⭐ Sangat Direkomendasikan</option>
                        <option value="recommended"        {{ $result->recommendation==='recommended'?'selected':'' }}>👍 Direkomendasikan</option>
                        <option value="consider"           {{ $result->recommendation==='consider'?'selected':'' }}>🤔 Pertimbangkan</option>
                        <option value="not_recommended"    {{ $result->recommendation==='not_recommended'?'selected':'' }}>❌ Tidak Direkomendasikan</option>
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label">Kekuatan</label>
                    <textarea name="strengths" rows="3" class="form-input"
                              placeholder="Tulis kekuatan kandidat...">{{ $result->strengths }}</textarea>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label">Kelemahan</label>
                    <textarea name="weaknesses" rows="3" class="form-input"
                              placeholder="Tulis kelemahan kandidat...">{{ $result->weaknesses }}</textarea>
                </div>

                <div style="margin-bottom:14px;">
                    <label class="form-label">Catatan HR</label>
                    <textarea name="hr_notes" rows="3" class="form-input"
                              placeholder="Catatan tambahan untuk tim HR...">{{ $result->hr_notes }}</textarea>
                </div>

                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-bottom:16px;">
                    <input type="checkbox" name="is_published" value="1"
                           {{ $result->is_published ? 'checked' : '' }}
                           style="accent-color:#3B82F6;width:16px;height:16px;">
                    <span style="font-size:13px;color:#475569;">Tampilkan hasil ke kandidat</span>
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                    💾 Simpan Catatan
                </button>
            </form>
            @endif
        </div>

        {{-- Meta info --}}
        <div class="card">
            <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:14px;">📌 Informasi Ujian</h3>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Mulai</div>
                    <div style="font-size:13px;color:#1E293B;">{{ $session_candidate->started_at?->format('d M Y H:i') ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Selesai</div>
                    <div style="font-size:13px;color:#1E293B;">{{ $session_candidate->completed_at?->format('d M Y H:i') ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">IP Address</div>
                    <div style="font-size:13px;color:#1E293B;font-family:'DM Mono',monospace;">{{ $session_candidate->ip_address ?? '-' }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Tab Switching</div>
                    <div style="font-size:13px;font-weight:700;color:{{ $session_candidate->tab_switch_count > 2 ? '#DC2626' : '#1E293B' }};">
                        {{ $session_candidate->tab_switch_count }}x
                        @if($session_candidate->tab_switch_count > 2) ⚠️ @endif
                    </div>
                </div>
                @if($result?->reviewed_by)
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Direview oleh</div>
                    <div style="font-size:13px;color:#1E293B;">{{ $result->reviewer->name ?? '-' }}</div>
                    <div style="font-size:11px;color:#94A3B8;">{{ $result->reviewed_at?->format('d M Y H:i') }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
