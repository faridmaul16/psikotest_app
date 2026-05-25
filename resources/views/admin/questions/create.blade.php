@extends('layouts.admin')
@section('title', isset($question) ? 'Edit Soal' : 'Tambah Soal')
@section('page-title', isset($question) ? 'Edit Soal' : 'Tambah Soal Baru')
@section('page-subtitle', 'Bank Soal Psikotes')

@section('content')
<div style="max-width:820px;">

<form method="POST"
      action="{{ isset($question) ? route('admin.questions.update', $question) : route('admin.questions.store') }}"
      enctype="multipart/form-data"
      id="question-form"
      onsubmit="prepareSubmit()">
    @csrf
    @if(isset($question)) @method('PUT') @endif

    @if($errors->any())
    <div style="background:#FEE2E2;border:1px solid #FECACA;border-radius:12px;padding:14px 16px;margin-bottom:16px;">
        <div style="font-weight:700;color:#991B1B;margin-bottom:4px;">Terjadi kesalahan:</div>
        <ul style="margin:0;padding-left:18px;color:#DC2626;font-size:13px;">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
    @endif

    {{-- ── Info Soal ────────────────────────────────────────── --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            📝 Informasi Soal
        </h3>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:16px;">
            <div>
                <label class="form-label">Kategori <span style="color:red">*</span></label>
                <select name="category_id" class="form-input" required>
                    <option value="">-- Pilih --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $question->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Tipe Soal <span style="color:red">*</span></label>
                <select name="question_type" id="question_type" class="form-input" required onchange="switchSection(this.value)">
                    <option value="multiple_choice" {{ old('question_type', $question->question_type ?? '') === 'multiple_choice' ? 'selected' : '' }}>Pilihan Ganda (ada jawaban benar)</option>
                    <option value="opinion"         {{ old('question_type', $question->question_type ?? '') === 'opinion'         ? 'selected' : '' }}>Opini / Survey (tanpa jawaban benar)</option>
                    <option value="true_false"      {{ old('question_type', $question->question_type ?? '') === 'true_false'      ? 'selected' : '' }}>Benar / Salah</option>
                    <option value="likert"          {{ old('question_type', $question->question_type ?? '') === 'likert'          ? 'selected' : '' }}>Likert Scale (1–5)</option>
                    <option value="essay"           {{ old('question_type', $question->question_type ?? '') === 'essay'           ? 'selected' : '' }}>Essay (teks bebas)</option>
                    <option value="disc_matrix"     {{ old('question_type', $question->question_type ?? '') === 'disc_matrix'     ? 'selected' : '' }}>DISC Matrix (P & K)</option>
                </select>
            </div>
            <div>
                <label class="form-label">Tingkat Kesulitan</label>
                <select name="difficulty" class="form-input">
                    <option value="1" {{ old('difficulty', $question->difficulty ?? 2) == 1 ? 'selected' : '' }}>😊 Mudah</option>
                    <option value="2" {{ old('difficulty', $question->difficulty ?? 2) == 2 ? 'selected' : '' }}>😐 Sedang</option>
                    <option value="3" {{ old('difficulty', $question->difficulty ?? 2) == 3 ? 'selected' : '' }}>😤 Sulit</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom:16px;">
            <label class="form-label">Teks Soal <span style="color:red">*</span></label>
            <textarea name="question_text" rows="3" class="form-input" required
                      placeholder="Tulis pertanyaan / judul grup di sini...">{{ old('question_text', $question->question_text ?? '') }}</textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div>
                <label class="form-label">Poin</label>
                <input type="number" name="point" value="{{ old('point', $question->point ?? 1) }}"
                       class="form-input" min="1" max="100">
            </div>
            <div>
                <label class="form-label">Gambar Soal <span style="font-weight:400;color:#94A3B8;font-size:11px;">(opsional)</span></label>
                @if(isset($question) && $question->question_image)
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;padding:8px 10px;background:#F8FAFC;border-radius:8px;border:1px solid #E2E8F0;">
                    <img src="{{ asset('storage/'.$question->question_image) }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                    <div style="flex:1;font-size:12px;color:#64748B;">Gambar soal saat ini</div>
                    <label style="display:flex;align-items:center;gap:5px;font-size:12px;color:#DC2626;cursor:pointer;">
                        <input type="checkbox" name="remove_question_image" value="1"> Hapus
                    </label>
                </div>
                @endif
                <input type="file" name="question_image" class="form-input" accept="image/*"
                       onchange="previewMainImage(this)">
                <div id="preview-main-img" style="display:none;margin-top:8px;">
                    <img style="max-height:120px;border-radius:8px;border:1px solid #E2E8F0;object-fit:contain;">
                </div>
            </div>
        </div>
    </div>

    {{-- ── Pilihan Jawaban ──────────────────────────────────── --}}
    <div class="card" style="margin-bottom:20px;" id="options-card">

        {{-- ===== SECTION: MULTIPLE CHOICE ===== --}}
        <div id="sec-multiple_choice">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:4px;">✅ Pilihan Jawaban</h3>
            <p style="font-size:13px;color:#64748B;margin-bottom:16px;">
                Centang ○ di kiri untuk menandai jawaban yang benar.
            </p>
            <div id="mc-list"></div>
            <button type="button" onclick="mcAdd()"
                    style="width:100%;padding:10px;background:#F0FDF4;color:#059669;border:2px dashed #A7F3D0;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;margin-top:4px;">
                + Tambah Pilihan
            </button>
            <div id="mc-correct-hint" style="display:none;margin-top:10px;padding:10px 14px;background:#DBEAFE;border-radius:8px;font-size:12px;color:#1D4ED8;font-weight:600;"></div>
        </div>

        {{-- ===== SECTION: OPINION / SURVEY ===== --}}
        <div id="sec-opinion" style="display:none;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:4px;">💭 Pilihan Jawaban (Opini)</h3>
            <div style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;padding:12px 14px;margin-bottom:14px;font-size:13px;color:#166534;">
                Tidak ada jawaban benar/salah. Isi <strong>Bobot (Poin)</strong> opsional untuk scoring kepribadian.
            </div>
            <div id="op-list"></div>
            <button type="button" onclick="opAdd()"
                    style="width:100%;padding:10px;background:#F5F3FF;color:#7C3AED;border:2px dashed #C4B5FD;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;margin-top:4px;">
                + Tambah Pilihan
            </button>
        </div>

        {{-- ===== SECTION: DISC MATRIX ===== --}}
        <div id="sec-disc_matrix" style="display:none;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:4px;">🎯 DISC Matrix (P & K)</h3>
            <div style="background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;color:#1E40AF;">
                Setiap baris berisi satu kata sifat. Kandidat memilih kolom
                <strong>P</strong> (Paling menggambarkan diri) dan <strong>K</strong> (Kurang menggambarkan diri).
                Isi bobot P dan K untuk masing-masing dimensi DISC.
            </div>

            {{-- Header tabel DISC --}}
            <div style="display:grid;grid-template-columns:1fr 80px 80px 80px 80px 40px;gap:8px;align-items:center;
                        padding:8px 12px;background:#F8FAFC;border-radius:8px;margin-bottom:8px;
                        font-size:12px;font-weight:700;color:#64748B;">
                <div>Kata Sifat / Deskripsi</div>
                <div style="text-align:center;">Bobot P</div>
                <div style="text-align:center;">Bobot K</div>
                <div style="text-align:center;font-size:10px;color:#94A3B8;">Dimensi</div>
                <div style="text-align:center;font-size:10px;color:#94A3B8;">(info)</div>
                <div></div>
            </div>

            <div id="disc-list"></div>

            <button type="button" onclick="discAdd()"
                    style="width:100%;padding:10px;background:#EFF6FF;color:#1D4ED8;border:2px dashed #BFDBFE;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;margin-top:4px;">
                + Tambah Kata Sifat
            </button>
            <p style="font-size:11px;color:#94A3B8;margin-top:8px;">
                Biasanya 1 soal DISC berisi 4 kata sifat (satu per dimensi D, I, S, C).
            </p>
        </div>

        {{-- ===== SECTION: TRUE / FALSE ===== --}}
        <div id="sec-true_false" style="display:none;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;">✓✗ Benar / Salah</h3>
            <div style="display:flex;gap:14px;">
                <label id="tf-benar" style="flex:1;display:flex;align-items:center;gap:10px;cursor:pointer;padding:16px 20px;border:2px solid #E2E8F0;border-radius:12px;transition:all .2s;">
                    <input type="radio" name="tf_correct" value="0"
                           style="accent-color:#10B981;width:18px;height:18px;"
                           onchange="highlightTF(0)">
                    <span style="font-size:15px;font-weight:700;color:#1E293B;">✓ Benar</span>
                </label>
                <label id="tf-salah" style="flex:1;display:flex;align-items:center;gap:10px;cursor:pointer;padding:16px 20px;border:2px solid #E2E8F0;border-radius:12px;transition:all .2s;">
                    <input type="radio" name="tf_correct" value="1"
                           style="accent-color:#EF4444;width:18px;height:18px;"
                           onchange="highlightTF(1)">
                    <span style="font-size:15px;font-weight:700;color:#1E293B;">✗ Salah</span>
                </label>
            </div>
        </div>

        {{-- ===== SECTION: LIKERT ===== --}}
        <div id="sec-likert" style="display:none;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:12px;">📊 Likert Scale</h3>
            <p style="font-size:13px;color:#64748B;margin-bottom:14px;">Skala 1–5 ditampilkan otomatis ke kandidat. Tidak perlu isi pilihan.</p>
            <div style="display:flex;gap:8px;">
                @foreach([1=>'Sangat Tidak Setuju',2=>'Tidak Setuju',3=>'Netral',4=>'Setuju',5=>'Sangat Setuju'] as $v => $d)
                <div style="flex:1;text-align:center;padding:14px 6px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;">
                    <div style="font-size:22px;font-weight:800;color:#3B82F6;">{{ $v }}</div>
                    <div style="font-size:10px;color:#94A3B8;margin-top:4px;line-height:1.3;">{{ $d }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== SECTION: ESSAY ===== --}}
        <div id="sec-essay" style="display:none;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:12px;">✍️ Essay</h3>
            <div style="padding:18px 20px;background:#FEF3C7;border-radius:10px;border:1px solid #FDE68A;font-size:13px;color:#92400E;">
                Kandidat akan mengetik jawaban bebas. Penilaian dilakukan manual oleh HR.
            </div>
        </div>

    </div>

    {{-- Penjelasan --}}
    <div class="card" style="margin-bottom:20px;">
        <label class="form-label" style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:10px;display:block;">
            💡 Penjelasan <span style="font-size:12px;font-weight:400;color:#94A3B8;">(opsional — hanya untuk HR)</span>
        </label>
        <textarea name="explanation" rows="2" class="form-input"
                  placeholder="Catatan atau penjelasan tambahan...">{{ old('explanation', $question->explanation ?? '') }}</textarea>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('admin.questions.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary" id="submit-btn">
            {{ isset($question) ? '💾 Simpan Perubahan' : '+ Tambahkan Soal' }}
        </button>
    </div>
</form>
</div>

@push('scripts')
<script>
const STORAGE_URL = "{{ asset('storage') }}";
// ════════════════════════════════════════════════════════════
// DATA AWAL (untuk mode edit)
// ════════════════════════════════════════════════════════════
@php
    $initType    = old('question_type', $question->question_type ?? 'multiple_choice');
    $initOptions = [];
    if (isset($question) && $question->options->isNotEmpty()) {
        foreach ($question->options as $o) {
            // disc_matrix: option_text berisi JSON
            if ($question->question_type === 'disc_matrix') {
                $decoded = json_decode($o->option_text, true) ?? [];
                $initOptions[] = [
                    'text'           => $decoded['text']    ?? '',
                    'score_p'        => $decoded['score_p'] ?? 0,
                    'score_k'        => $decoded['score_k'] ?? 0,
                    'is_correct'     => false,
                    'score_value'    => 0,
                    'existing_image' => $o->option_image ?? '',
                ];
            } else {
                $initOptions[] = [
                    'text'           => $o->option_text  ?? '',
                    'is_correct'     => (bool) $o->is_correct,
                    'score_value'    => $o->score_value  ?? 0,
                    'score_p'        => 0,
                    'score_k'        => 0,
                    'existing_image' => $o->option_image ?? '',
                ];
            }
        }
    }
    $initTfCorrect = isset($question) && $question->question_type === 'true_false'
        ? ($question->options->firstWhere('is_correct', true)?->sort_order ?? 0)
        : 0;
@endphp

const INIT_TYPE    = @json($initType);
const INIT_OPTIONS = @json($initOptions);
const INIT_TF      = {{ $initTfCorrect }};
const LABELS       = ['A','B','C','D','E','F'];
const DISC_DIMS    = ['D','I','S','C']; // label dimensi DISC

// ════════════════════════════════════════════════════════════
// STATE
// ════════════════════════════════════════════════════════════
let currentType  = INIT_TYPE;
let mcOptions    = [];
let opOptions    = [];
let discOptions  = [];  // [{text, score_p, score_k}]
let tfCorrect    = INIT_TF;

// ════════════════════════════════════════════════════════════
// BOOT
// ════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', () => {
    if (INIT_OPTIONS.length > 0) {
        if (INIT_TYPE === 'multiple_choice' || INIT_TYPE === 'true_false') {
            mcOptions = INIT_OPTIONS.map(o => ({
                text: o.text, is_correct: o.is_correct,
                score_value: o.score_value,
                existing_image: o.existing_image, newFile: null, remove_image: false
            }));
        } else if (INIT_TYPE === 'opinion') {
            opOptions = INIT_OPTIONS.map(o => ({
                text: o.text, score_value: o.score_value,
                existing_image: o.existing_image, newFile: null, remove_image: false
            }));
        } else if (INIT_TYPE === 'disc_matrix') {
            discOptions = INIT_OPTIONS.map(o => ({
                text: o.text, score_p: o.score_p, score_k: o.score_k
            }));
        }
    }

    if (mcOptions.length === 0) {
        mcOptions = Array(4).fill(null).map(() =>
            ({text:'',is_correct:false,existing_image:'',newFile:null,remove_image:false}));
    }
    if (opOptions.length === 0) {
        opOptions = Array(4).fill(null).map(() =>
            ({text:'',score_value:0,existing_image:'',newFile:null,remove_image:false}));
    }
    if (discOptions.length === 0) {
        // Default 4 baris (D, I, S, C)
        discOptions = DISC_DIMS.map(d => ({text:'', score_p:0, score_k:0}));
    }

    switchSection(INIT_TYPE);
    if (INIT_TYPE === 'true_false') highlightTF(INIT_TF);
});

// ════════════════════════════════════════════════════════════
// SWITCH SECTION
// ════════════════════════════════════════════════════════════
function switchSection(type) {
    currentType = type;
    ['multiple_choice','opinion','disc_matrix','true_false','likert','essay'].forEach(t => {
        document.getElementById('sec-' + t).style.display = (t === type) ? '' : 'none';
    });
    if (type === 'multiple_choice') renderMC();
    if (type === 'opinion')         renderOP();
    if (type === 'disc_matrix')     renderDISC();
    if (type === 'true_false')      highlightTF(tfCorrect);
}

// ════════════════════════════════════════════════════════════
// DISC MATRIX — render
// ════════════════════════════════════════════════════════════
function renderDISC() {
    const list = document.getElementById('disc-list');
    list.innerHTML = '';
    discOptions.forEach((opt, i) => {
        const dim = DISC_DIMS[i] ?? (i+1);
        const dimColors = {D:'#EF4444',I:'#F59E0B',S:'#10B981',C:'#3B82F6'};
        const dimColor  = dimColors[dim] ?? '#64748B';

        const row = document.createElement('div');
        row.style.cssText = `
            display:grid;
            grid-template-columns:1fr 80px 80px 80px 80px 40px;
            gap:8px;align-items:center;
            padding:10px 12px;
            border:1.5px solid #E2E8F0;
            border-radius:10px;
            margin-bottom:8px;
            background:white;
        `;
        row.innerHTML = `
            <input type="text"
                   value="${escHtml(opt.text)}"
                   placeholder="Contoh: Gampangan, Mudah setuju"
                   style="width:100%;padding:8px 10px;border:1.5px solid #E2E8F0;border-radius:8px;
                          font-size:13px;outline:none;color:#1E293B;"
                   onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E2E8F0'"
                   oninput="discUpdateText(${i}, this.value)">

            <input type="number" value="${opt.score_p}"
                   placeholder="0"
                   style="width:100%;padding:8px 6px;border:1.5px solid #E2E8F0;border-radius:8px;
                          font-size:13px;text-align:center;outline:none;"
                   min="0" max="100" step="1"
                   onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E2E8F0'"
                   oninput="discUpdate(${i},'score_p',this.value)">

            <input type="number" value="${opt.score_k}"
                   placeholder="0"
                   style="width:100%;padding:8px 6px;border:1.5px solid #E2E8F0;border-radius:8px;
                          font-size:13px;text-align:center;outline:none;"
                   min="0" max="100" step="1"
                   onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E2E8F0'"
                   oninput="discUpdate(${i},'score_k',this.value)">

            <div style="text-align:center;">
                <span style="display:inline-block;width:28px;height:28px;border-radius:6px;
                             background:${dimColor}20;color:${dimColor};
                             font-weight:800;font-size:13px;line-height:28px;">
                    ${dim}
                </span>
            </div>

            <div style="text-align:center;font-size:10px;color:#94A3B8;line-height:1.3;">
                ${discDimName(dim)}
            </div>

            <button type="button" onclick="discRemove(${i})"
                    style="padding:5px 8px;background:#FEE2E2;color:#DC2626;border:none;
                           border-radius:8px;font-size:13px;cursor:pointer;font-weight:700;">✕</button>
        `;
        list.appendChild(row);
    });
}

function discDimName(dim) {
    return {D:'Dominance',I:'Influence',S:'Steadiness',C:'Compliance'}[dim] ?? '';
}
function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function discUpdateText(idx, val) { discOptions[idx].text = val; }
function discUpdate(idx, key, val) { discOptions[idx][key] = parseFloat(val) || 0; }
function discRemove(idx) {
    if (discOptions.length <= 2) { alert('Minimal 2 kata sifat'); return; }
    discOptions.splice(idx, 1);
    renderDISC();
}
function discAdd() {
    if (discOptions.length >= 8) { alert('Maksimal 8 kata sifat'); return; }
    discOptions.push({text:'', score_p:0, score_k:0});
    renderDISC();
}

// ════════════════════════════════════════════════════════════
// MULTIPLE CHOICE — render
// ════════════════════════════════════════════════════════════
function renderMC() {
    const list = document.getElementById('mc-list');
    list.innerHTML = '';
    mcOptions.forEach((opt, i) => {
        const row = document.createElement('div');
        row.id    = 'mc-row-' + i;
        row.style.cssText = `border:1.5px solid ${opt.is_correct ? '#10B981' : '#E2E8F0'};
            border-radius:14px;padding:14px 16px;margin-bottom:10px;
            background:${opt.is_correct ? '#F0FDF4' : 'white'};transition:all .2s;`;
        row.innerHTML = buildRowHTML(i, opt, 'mc');
        list.appendChild(row);
    });
    syncMCHint();
}

function buildRowHTML(i, opt, kind) {
    const lbl     = LABELS[i] ?? (i+1);
    const bgBadge = kind === 'mc' ? '#3B82F6' : '#8B5CF6';

    let existingHtml = '';
    if (opt.existing_image) {
        existingHtml = `
        <div id="${kind}-existing-${i}" style="display:flex;align-items:center;gap:8px;padding:6px 8px;
             background:#F8FAFC;border-radius:8px;border:1px solid #E2E8F0;margin-bottom:6px;">
            <img src="${STORAGE_URL}/${opt.existing_image}"
                style="width:44px;height:44px;object-fit:cover;border-radius:6px;flex-shrink:0;">
            <div style="flex:1;font-size:11px;color:#64748B;">Gambar saat ini</div>
            <label style="font-size:11px;color:#DC2626;cursor:pointer;display:flex;align-items:center;gap:4px;">
                <input type="checkbox" onchange="${kind}RemoveImg(this,${i})" ${opt.remove_image ? 'checked' : ''}> Hapus
            </label>
        </div>`;
    }

    const scoreHtml = kind === 'op' ? `
        <div style="display:flex;align-items:center;gap:6px;margin-left:auto;">
            <label style="font-size:12px;font-weight:600;color:#6B7280;white-space:nowrap;">Bobot:</label>
            <input type="number" value="${opt.score_value ?? 0}"
                   style="width:65px;padding:5px 8px;border:1.5px solid #E2E8F0;border-radius:8px;font-size:13px;text-align:center;outline:none;"
                   min="0" max="100" step="0.5"
                   onchange="opUpdateScore(${i}, this.value)"
                   onfocus="this.style.borderColor='#8B5CF6'" onblur="this.style.borderColor='#E2E8F0'">
        </div>` : '';

    const radioHtml = kind === 'mc' ? `
        <input type="radio" name="ui_correct_option" value="${i}"
               ${opt.is_correct ? 'checked' : ''}
               style="accent-color:#10B981;width:18px;height:18px;flex-shrink:0;cursor:pointer;"
               onchange="mcSetCorrect(${i})">` : '';

    return `
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        ${radioHtml}
        <div style="min-width:32px;height:32px;background:${bgBadge};border-radius:8px;
             display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;color:white;">
            ${lbl}
        </div>
        <span style="flex:1;font-size:13px;font-weight:700;color:#374151;">Pilihan ${lbl}</span>
        ${scoreHtml}
        <button type="button" onclick="${kind}Remove(${i})"
                style="padding:5px 10px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">✕</button>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
        <div>
            <label style="font-size:12px;font-weight:700;color:#6B7280;display:block;margin-bottom:6px;">
                💬 Teks <span style="font-weight:400;color:#9CA3AF;font-size:11px;">(opsional jika ada gambar)</span>
            </label>
            <textarea style="width:100%;padding:10px 12px;border:1.5px solid #E2E8F0;border-radius:10px;
                      font-size:13px;resize:vertical;outline:none;color:#1E293B;transition:border .2s;" rows="2"
                      placeholder="Teks pilihan jawaban..."
                      onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E2E8F0'"
                      onchange="${kind}UpdateText(${i}, this.value)">${opt.text ?? ''}</textarea>
        </div>
        <div>
            <label style="font-size:12px;font-weight:700;color:#6B7280;display:block;margin-bottom:6px;">
                🖼️ Gambar <span style="font-weight:400;color:#9CA3AF;font-size:11px;">(opsional)</span>
            </label>
            ${existingHtml}
            <div id="${kind}-upload-${i}"
                 style="border:2px dashed #E2E8F0;border-radius:10px;padding:10px 8px;text-align:center;
                        cursor:pointer;min-height:68px;display:flex;flex-direction:column;
                        align-items:center;justify-content:center;transition:all .2s;
                        ${opt.newFile ? 'border-color:#10B981;background:#F0FDF4;' : ''}"
                 onclick="document.getElementById('${kind}-file-${i}').click()"
                 ondragover="event.preventDefault();this.style.borderColor='#3B82F6'"
                 ondragleave="this.style.borderColor='${opt.newFile ? '#10B981' : '#E2E8F0'}'"
                 ondrop="${kind}Drop(event,${i})">
                <input type="file" id="${kind}-file-${i}" accept="image/*" style="display:none;"
                       onchange="${kind}PickFile(this,${i})">
                <div id="${kind}-ph-${i}" style="${opt.newFile ? 'display:none;' : ''}">
                    <div style="font-size:20px;">📁</div>
                    <div style="font-size:11px;color:#9CA3AF;margin-top:2px;">Klik atau drag</div>
                </div>
                <div id="${kind}-pw-${i}" style="${opt.newFile ? '' : 'display:none;'}position:relative;width:100%;">
                    <img id="${kind}-pi-${i}" src="${opt.newFile ? URL.createObjectURL(opt.newFile) : ''}"
                         style="max-height:72px;border-radius:6px;max-width:100%;object-fit:contain;">
                    <button type="button" onclick="${kind}ClearFile(event,${i})"
                            style="position:absolute;top:-5px;right:-5px;width:18px;height:18px;border-radius:50%;
                                   background:#DC2626;color:white;border:none;font-size:10px;cursor:pointer;line-height:18px;">✕</button>
                </div>
            </div>
        </div>
    </div>`;
}

// MC helpers
function mcSetCorrect(idx) { mcOptions.forEach((o,i) => o.is_correct=(i===idx)); renderMC(); }
function mcUpdateText(idx,val) { mcOptions[idx].text = val; }
function mcRemove(idx) { if(mcOptions.length<=2){alert('Minimal 2 pilihan');return;} mcOptions.splice(idx,1); renderMC(); }
function mcAdd() { if(mcOptions.length>=6){alert('Maksimal 6 pilihan');return;} mcOptions.push({text:'',is_correct:false,existing_image:'',newFile:null,remove_image:false}); renderMC(); }
function mcPickFile(input,idx) { if(!input.files?.[0])return; mcOptions[idx].newFile=input.files[0]; showFilePreview('mc',idx,input.files[0]); }
function mcClearFile(event,idx) { event.stopPropagation(); mcOptions[idx].newFile=null; clearFilePreview('mc',idx); }
function mcRemoveImg(cb,idx) { mcOptions[idx].remove_image=cb.checked; }
function mcDrop(event,idx) { event.preventDefault(); const f=event.dataTransfer.files[0]; if(!f?.type.startsWith('image/'))return; mcOptions[idx].newFile=f; showFilePreview('mc',idx,f); }
function syncMCHint() {
    const hint=document.getElementById('mc-correct-hint');
    const correct=mcOptions.findIndex(o=>o.is_correct);
    if(correct>=0){hint.style.display='';hint.textContent='✓ Jawaban benar: Pilihan '+(LABELS[correct]??correct+1);}
    else{hint.style.display='none';}
}

// Opinion helpers
function renderOP() {
    const list=document.getElementById('op-list'); list.innerHTML='';
    opOptions.forEach((opt,i) => { const row=document.createElement('div'); row.id='op-row-'+i;
        row.style.cssText='border:1.5px solid #E2E8F0;border-radius:14px;padding:14px 16px;margin-bottom:10px;background:white;';
        row.innerHTML=buildRowHTML(i,opt,'op'); list.appendChild(row); });
}
function opUpdateText(idx,val) { opOptions[idx].text=val; }
function opUpdateScore(idx,val) { opOptions[idx].score_value=parseFloat(val)||0; }
function opRemove(idx) { if(opOptions.length<=2){alert('Minimal 2 pilihan');return;} opOptions.splice(idx,1); renderOP(); }
function opAdd() { if(opOptions.length>=6){alert('Maksimal 6 pilihan');return;} opOptions.push({text:'',score_value:0,existing_image:'',newFile:null,remove_image:false}); renderOP(); }
function opPickFile(input,idx) { if(!input.files?.[0])return; opOptions[idx].newFile=input.files[0]; showFilePreview('op',idx,input.files[0]); }
function opClearFile(event,idx) { event.stopPropagation(); opOptions[idx].newFile=null; clearFilePreview('op',idx); }
function opRemoveImg(cb,idx) { opOptions[idx].remove_image=cb.checked; }
function opDrop(event,idx) { event.preventDefault(); const f=event.dataTransfer.files[0]; if(!f?.type.startsWith('image/'))return; opOptions[idx].newFile=f; showFilePreview('op',idx,f); }

// TF helpers
function highlightTF(idx) {
    tfCorrect=idx;
    ['benar','salah'].forEach((k,i) => {
        const el=document.getElementById('tf-'+k); if(!el)return;
        el.style.borderColor=i===idx?'#10B981':'#E2E8F0';
        el.style.background=i===idx?'#F0FDF4':'white';
    });
}

// File preview helpers
function showFilePreview(kind,idx,file) {
    const ph=document.getElementById(`${kind}-ph-${idx}`);
    const pw=document.getElementById(`${kind}-pw-${idx}`);
    const pi=document.getElementById(`${kind}-pi-${idx}`);
    const ua=document.getElementById(`${kind}-upload-${idx}`);
    if(!ph||!pw||!pi)return;
    ph.style.display='none'; pw.style.display='block'; pi.src=URL.createObjectURL(file);
    if(ua){ua.style.borderColor='#10B981';ua.style.background='#F0FDF4';}
}
function clearFilePreview(kind,idx) {
    const ph=document.getElementById(`${kind}-ph-${idx}`);
    const pw=document.getElementById(`${kind}-pw-${idx}`);
    const ua=document.getElementById(`${kind}-upload-${idx}`);
    if(!ph||!pw)return;
    ph.style.display=''; pw.style.display='none';
    if(ua){ua.style.borderColor='#E2E8F0';ua.style.background='white';}
}

// Gambar soal utama
function previewMainImage(input) {
    if(!input.files?.[0])return;
    const r=new FileReader();
    r.onload=e=>{const el=document.getElementById('preview-main-img');el.style.display='block';el.querySelector('img').src=e.target.result;};
    r.readAsDataURL(input.files[0]);
}

// ════════════════════════════════════════════════════════════
// PRE-SUBMIT
// ════════════════════════════════════════════════════════════
function prepareSubmit() {
    const form = document.getElementById('question-form');
    form.querySelectorAll('.js-injected').forEach(el => el.remove());

    const type = currentType;
    if      (type === 'multiple_choice') injectMCInputs(form);
    else if (type === 'opinion')         injectOPInputs(form);
    else if (type === 'true_false')      injectTFInputs(form);
    else if (type === 'disc_matrix')     injectDISCInputs(form);
}

function injectMCInputs(form) {
    let correctIdx = mcOptions.findIndex(o=>o.is_correct);
    if(correctIdx<0) correctIdx=0;
    addHidden(form,'correct_option',correctIdx);
    mcOptions.forEach((opt,i) => {
        addHidden(form,`options[${i}][text]`,opt.text??'');
        addHidden(form,`options[${i}][score_value]`,0);
        addHidden(form,`options[${i}][existing_image]`,opt.existing_image??'');
        if(opt.remove_image) addHidden(form,`options[${i}][remove_image]`,'1');
    });
}

function injectOPInputs(form) {
    addHidden(form,'correct_option','');
    opOptions.forEach((opt,i) => {
        addHidden(form,`options[${i}][text]`,opt.text??'');
        addHidden(form,`options[${i}][score_value]`,opt.score_value??0);
        addHidden(form,`options[${i}][existing_image]`,opt.existing_image??'');
        if(opt.remove_image) addHidden(form,`options[${i}][remove_image]`,'1');
    });
}

function injectTFInputs(form) {
    addHidden(form,'correct_option',tfCorrect);
    addHidden(form,'options[0][text]','Benar');
    addHidden(form,'options[0][score_value]',0);
    addHidden(form,'options[0][existing_image]','');
    addHidden(form,'options[1][text]','Salah');
    addHidden(form,'options[1][score_value]',0);
    addHidden(form,'options[1][existing_image]','');
}

function injectDISCInputs(form) {
    // Tidak ada correct_option untuk DISC
    addHidden(form, 'correct_option', '');
    discOptions.forEach((opt, i) => {
        addHidden(form, `options[${i}][text]`,    opt.text    ?? '');
        addHidden(form, `options[${i}][score_p]`, opt.score_p ?? 0);
        addHidden(form, `options[${i}][score_k]`, opt.score_k ?? 0);
        // score_value & existing_image kosong untuk DISC
        addHidden(form, `options[${i}][score_value]`,    0);
        addHidden(form, `options[${i}][existing_image]`, '');
    });
}

function addHidden(form,name,value) {
    const el=document.createElement('input');
    el.type='hidden'; el.name=name; el.value=value; el.className='js-injected';
    form.appendChild(el);
}
</script>
@endpush
@endsection