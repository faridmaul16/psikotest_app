@extends('layouts.admin')
@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru')
@section('page-subtitle', 'Kategori digunakan untuk mengelompokkan soal psikotes')

@section('content')
<div style="max-width:640px;">
<form method="POST"
      action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
    @csrf
    @if(isset($category)) @method('PUT') @endif

    @if($errors->any())
    <div style="background:#FEE2E2;border:1px solid #FECACA;border-radius:12px;padding:14px 16px;margin-bottom:16px;">
        <div style="font-weight:700;color:#991B1B;margin-bottom:4px;">Terjadi kesalahan:</div>
        <ul style="margin:0;padding-left:18px;color:#DC2626;font-size:13px;">
            @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            Informasi Kategori
        </h3>
        <div style="display:flex;flex-direction:column;gap:16px;">

            {{-- Nama --}}
            <div>
                <label class="form-label">Nama Kategori <span style="color:red">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
                       class="form-input" placeholder="cth: Tes Kecerdasan (IQ)" required>
                @error('name')<div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            {{-- Kode & Icon --}}
            <div style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:end;">
                <div>
                    <label class="form-label">Kode Unik <span style="color:red">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $category->code ?? '') }}"
                           class="form-input" placeholder="cth: IQ, DISC, VERBAL"
                           style="text-transform:uppercase;font-family:'DM Mono',monospace;" required
                           oninput="this.value=this.value.toUpperCase().replace(/\s/g,'')">
                    <div style="font-size:11px;color:#94A3B8;margin-top:4px;">Huruf kapital, tanpa spasi, maks 20 karakter</div>
                    @error('code')<div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>
                <div style="width:90px;">
                    <label class="form-label">Icon <span style="font-weight:400;color:#94A3B8;">(emoji)</span></label>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <input type="text" name="icon" id="icon-input"
                               value="{{ old('icon', $category->icon ?? '📊') }}"
                               class="form-input" style="width:60px;text-align:center;font-size:22px;padding:6px;"
                               maxlength="4" placeholder="📊">
                        <div id="icon-preview"
                             style="width:44px;height:44px;border-radius:10px;background:var(--ic-bg, #F1F5F9);display:flex;align-items:center;justify-content:center;font-size:22px;border:1px solid #E2E8F0;">
                            {{ old('icon', $category->icon ?? '📊') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Preset icon chips --}}
            <div>
                <div style="font-size:12px;font-weight:600;color:#64748B;margin-bottom:8px;">Pilih cepat:</div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    @foreach(['🧠','🎭','💼','🎯','💬','📊','🔢','🖊️','📐','🏆','🔍','⚡','💡','🌟','📋'] as $em)
                    <button type="button" onclick="setIcon('{{ $em }}')"
                            style="width:36px;height:36px;border-radius:8px;border:1.5px solid #E2E8F0;background:white;font-size:18px;cursor:pointer;transition:all .15s;"
                            onmouseover="this.style.borderColor='#3B82F6';this.style.background='#EFF6FF'"
                            onmouseout="this.style.borderColor='#E2E8F0';this.style.background='white'">{{ $em }}</button>
                    @endforeach
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-input"
                          placeholder="Deskripsi singkat tujuan tes ini...">{{ old('description', $category->description ?? '') }}</textarea>
            </div>

            {{-- Tipe Penilaian --}}
            <div>
                <label class="form-label">Tipe Penilaian <span style="color:red">*</span></label>
                <div style="display:flex;flex-direction:column;gap:8px;" id="scoring-options">
                    @php
                        $scoringTypes = [
                            'correct_answer' => [
                                'label' => '✓ Benar / Salah',
                                'desc'  => 'Setiap soal punya satu jawaban benar. Skor dihitung dari jumlah jawaban benar.',
                                'color' => '#3B82F6',
                                'bg'    => '#EFF6FF',
                                'use'   => 'Cocok untuk: Tes IQ, Tes Verbal, Tes Konsentrasi',
                            ],
                            'likert' => [
                                'label' => '📊 Likert Scale (1–5)',
                                'desc'  => 'Kandidat memilih skala 1 sampai 5. Skor dijumlahkan dari semua pilihan.',
                                'color' => '#8B5CF6',
                                'bg'    => '#F5F3FF',
                                'use'   => 'Cocok untuk: Skala Kepuasan, Motivasi Kerja',
                            ],
                            'opinion' => [
                                'label' => '💭 Opini / Survey',
                                'desc'  => 'Tidak ada jawaban benar/salah. Setiap pilihan memiliki bobot nilai yang dapat diatur.',
                                'color' => '#10B981',
                                'bg'    => '#F0FDF4',
                                'use'   => 'Cocok untuk: Tes Kepribadian DISC, Holland, Big Five',
                            ],
                            'weighted' => [
                                'label' => '⚖️ Berbobot',
                                'desc'  => 'Setiap pilihan jawaban memiliki nilai skor berbeda-beda yang ditentukan HR.',
                                'color' => '#F59E0B',
                                'bg'    => '#FFFBEB',
                                'use'   => 'Cocok untuk: Tes dengan bobot nilai kustom per opsi',
                            ],
                        ];
                        $currentScoring = old('scoring_type', $category->scoring_type ?? 'correct_answer');
                    @endphp

                    @foreach($scoringTypes as $val => $st)
                    <label style="display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border:2px solid {{ $currentScoring === $val ? $st['color'] : '#E2E8F0' }};
                                  border-radius:12px;cursor:pointer;background:{{ $currentScoring === $val ? $st['bg'] : 'white' }};transition:all .2s;"
                           id="scoring-label-{{ $val }}"
                           onclick="selectScoring('{{ $val }}', '{{ $st['color'] }}', '{{ $st['bg'] }}')">
                        <input type="radio" name="scoring_type" value="{{ $val }}"
                               {{ $currentScoring === $val ? 'checked' : '' }}
                               style="accent-color:{{ $st['color'] }};width:17px;height:17px;margin-top:1px;flex-shrink:0;">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:#1E293B;">{{ $st['label'] }}</div>
                            <div style="font-size:12px;color:#64748B;margin-top:2px;line-height:1.4;">{{ $st['desc'] }}</div>
                            <div style="font-size:11px;font-weight:600;color:{{ $st['color'] }};margin-top:4px;">{{ $st['use'] }}</div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('scoring_type')<div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
            </div>

            {{-- Warna Tema --}}
            <div>
                <label class="form-label">Warna Tema</label>
                <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:8px;">
                    @foreach(['#3B82F6','#8B5CF6','#10B981','#F59E0B','#EF4444','#EC4899','#06B6D4','#84CC16','#F97316','#6366F1'] as $color)
                    <label style="cursor:pointer;">
                        <input type="radio" name="color_radio" value="{{ $color }}"
                               {{ old('color', $category->color ?? '#3B82F6') === $color ? 'checked' : '' }}
                               style="display:none;"
                               onchange="selectColor('{{ $color }}')">
                        <div onclick="selectColor('{{ $color }}')"
                             style="width:34px;height:34px;border-radius:50%;background:{{ $color }};cursor:pointer;transition:all .2s;
                                    border:3px solid {{ old('color', $category->color ?? '#3B82F6') === $color ? '#1E293B' : 'transparent' }};
                                    transform:{{ old('color', $category->color ?? '#3B82F6') === $color ? 'scale(1.2)' : 'scale(1)' }};"
                             class="color-swatch" data-color="{{ $color }}"></div>
                    </label>
                    @endforeach
                    <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                        <input type="color" id="custom-color-picker"
                               value="{{ old('color', $category->color ?? '#3B82F6') }}"
                               style="width:34px;height:34px;border:none;border-radius:50%;cursor:pointer;padding:0;background:none;"
                               oninput="selectColor(this.value)">
                        <div style="font-size:10px;color:#94A3B8;">Custom</div>
                    </div>
                </div>
                <input type="hidden" name="color" id="color-value"
                       value="{{ old('color', $category->color ?? '#3B82F6') }}">
                {{-- Preview --}}
                <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;">
                    <div id="color-preview-bar" style="width:4px;height:36px;border-radius:100px;background:{{ old('color', $category->color ?? '#3B82F6') }};"></div>
                    <div id="color-preview-badge"
                         style="padding:4px 12px;border-radius:100px;font-size:12px;font-weight:700;
                                background:{{ old('color', $category->color ?? '#3B82F6') }}20;
                                color:{{ old('color', $category->color ?? '#3B82F6') }};">
                        Contoh Badge Kategori
                    </div>
                    <code id="color-preview-hex" style="font-size:11px;color:#94A3B8;font-family:'DM Mono',monospace;">
                        {{ old('color', $category->color ?? '#3B82F6') }}
                    </code>
                </div>
            </div>

            {{-- Urutan --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order"
                           value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                           class="form-input" min="0" placeholder="0">
                    <div style="font-size:11px;color:#94A3B8;margin-top:4px;">Angka kecil = tampil lebih dahulu</div>
                </div>
                @if(isset($category))
                <div style="display:flex;align-items:flex-end;padding-bottom:2px;">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;padding:10px 14px;background:#F8FAFC;border-radius:10px;border:1px solid #E2E8F0;width:100%;">
                        <input type="checkbox" name="is_active" value="1"
                               {{ $category->is_active ? 'checked' : '' }}
                               style="accent-color:#10B981;width:17px;height:17px;">
                        <div>
                            <div style="font-size:13px;font-weight:600;color:#1E293B;">Kategori Aktif</div>
                            <div style="font-size:11px;color:#94A3B8;">Muncul di pilihan saat buat soal</div>
                        </div>
                    </label>
                </div>
                @endif
            </div>

        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            {{ isset($category) ? '💾 Simpan Perubahan' : '+ Tambah Kategori' }}
        </button>
    </div>
</form>
</div>

@push('scripts')
<script>
// ── Icon ────────────────────────────────────────────────────
document.getElementById('icon-input').addEventListener('input', function() {
    document.getElementById('icon-preview').textContent = this.value || '📊';
});
function setIcon(emoji) {
    document.getElementById('icon-input').value   = emoji;
    document.getElementById('icon-preview').textContent = emoji;
}

// ── Scoring type radio ───────────────────────────────────────
const scoringMeta = {
    'correct_answer': { color: '#3B82F6', bg: '#EFF6FF' },
    'likert':         { color: '#8B5CF6', bg: '#F5F3FF' },
    'opinion':        { color: '#10B981', bg: '#F0FDF4' },
    'weighted':       { color: '#F59E0B', bg: '#FFFBEB' },
};
function selectScoring(val, color, bg) {
    Object.keys(scoringMeta).forEach(k => {
        const lbl = document.getElementById('scoring-label-' + k);
        if (!lbl) return;
        const m = scoringMeta[k];
        lbl.style.borderColor = k === val ? m.color : '#E2E8F0';
        lbl.style.background  = k === val ? m.bg    : 'white';
    });
    const radio = document.querySelector(`input[name="scoring_type"][value="${val}"]`);
    if (radio) radio.checked = true;
}

// ── Color picker ─────────────────────────────────────────────
function selectColor(hex) {
    // Update hidden input
    document.getElementById('color-value').value = hex;
    document.getElementById('custom-color-picker').value = hex;

    // Update swatch borders
    document.querySelectorAll('.color-swatch').forEach(el => {
        const isSelected = el.dataset.color === hex;
        el.style.border     = isSelected ? '3px solid #1E293B' : '3px solid transparent';
        el.style.transform  = isSelected ? 'scale(1.2)' : 'scale(1)';
    });

    // Update preview
    document.getElementById('color-preview-bar').style.background   = hex;
    document.getElementById('color-preview-hex').textContent        = hex;
    document.getElementById('color-preview-badge').style.background = hex + '20';
    document.getElementById('color-preview-badge').style.color      = hex;
    document.getElementById('icon-preview').style.background        = hex + '18';
}
</script>
@endpush
@endsection
