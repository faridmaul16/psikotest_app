@extends('layouts.admin')
@section('title', isset($package) ? 'Edit Paket' : 'Buat Paket Tes')
@section('page-title', isset($package) ? 'Edit Paket Tes' : 'Buat Paket Tes Baru')
@section('page-subtitle', 'Susun kombinasi kategori soal untuk satu sesi rekrutmen')

@section('content')
<div style="max-width:820px;">
<form method="POST"
      action="{{ isset($package) ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
    @csrf
    @if(isset($package)) @method('PUT') @endif

    {{-- Info Umum --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            📦 Informasi Paket
        </h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div style="grid-column:1/-1;">
                <label class="form-label">Nama Paket <span style="color:red">*</span></label>
                <input type="text" name="name" value="{{ old('name', $package->name ?? '') }}"
                       class="form-input" placeholder="cth: Paket Rekrutmen Staff IT" required>
                @error('name')<div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <div style="grid-column:1/-1;">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-input"
                          placeholder="Deskripsi singkat paket tes...">{{ old('description', $package->description ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label">Total Durasi (menit) <span style="color:red">*</span></label>
                <input type="number" name="total_duration"
                       value="{{ old('total_duration', $package->total_duration ?? 60) }}"
                       class="form-input" min="5" max="480" required>
                <div style="font-size:11px;color:#94A3B8;margin-top:4px;">Waktu total untuk seluruh bagian tes</div>
            </div>
            <div>
                <label class="form-label">Nilai Lulus (%) <span style="color:red">*</span></label>
                <input type="number" name="passing_score"
                       value="{{ old('passing_score', $package->passing_score ?? 60) }}"
                       class="form-input" min="0" max="100" required>
            </div>
        </div>
    </div>

    {{-- Pengaturan --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            ⚙️ Pengaturan Ujian
        </h3>
        <div style="display:flex;flex-direction:column;gap:14px;">
            <label style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#F8FAFC;border-radius:12px;cursor:pointer;">
                <div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">🔀 Acak Urutan Soal</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:2px;">Soal tampil dalam urutan acak untuk setiap peserta</div>
                </div>
                <input type="checkbox" name="randomize_questions" value="1"
                       {{ old('randomize_questions', $package->randomize_questions ?? true) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#3B82F6;">
            </label>
            <label style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#F8FAFC;border-radius:12px;cursor:pointer;">
                <div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">👁 Tampilkan Hasil ke Kandidat</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:2px;">Kandidat dapat melihat skornya setelah ujian (jika disetujui HR)</div>
                </div>
                <input type="checkbox" name="show_result_to_candidate" value="1"
                       {{ old('show_result_to_candidate', $package->show_result_to_candidate ?? false) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#3B82F6;">
            </label>
            <label style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#F8FAFC;border-radius:12px;cursor:pointer;">
                <div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">↩ Izinkan Review Jawaban</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:2px;">Peserta dapat kembali ke soal sebelumnya</div>
                </div>
                <input type="checkbox" name="allow_review" value="1"
                       {{ old('allow_review', $package->allow_review ?? false) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#3B82F6;">
            </label>
        </div>
    </div>

    {{-- Bagian / Sections --}}
    <div class="card" style="margin-bottom:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;">📂 Bagian Tes (Sections)</h3>
            <button type="button" onclick="addSection()" class="btn btn-secondary" style="font-size:13px;">
                + Tambah Bagian
            </button>
        </div>

        <div style="background:#DBEAFE;border-radius:10px;padding:12px 14px;font-size:13px;color:#1D4ED8;margin-bottom:16px;display:flex;align-items:flex-start;gap:8px;">
            <span style="flex-shrink:0;">💡</span>
            <div>
                Setiap bagian mengambil soal secara acak dari kategori yang dipilih.
                Pastikan jumlah soal tidak melebihi bank soal yang tersedia.
            </div>
        </div>

        <div id="sections-list">
            @php
                $sections = old('sections', isset($package)
                    ? $package->sections->map(fn($s) => [
                        'category_id'    => $s->category_id,
                        'question_count' => $s->question_count,
                        'duration'       => $s->duration,
                    ])->toArray()
                    : [['category_id'=>'','question_count'=>10,'duration'=>30]]
                );
            @endphp

            @foreach($sections as $i => $sec)
            <div class="section-row" style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:12px;padding:16px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0;">
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="sections[{{ $i }}][category_id]" class="form-input" required onchange="updateCategoryInfo(this)">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                data-color="{{ $cat->color }}"
                                data-count="{{ $cat->active_questions_count ?? $cat->activeQuestions->count() }}"
                                {{ ($sec['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->activeQuestions->count() }} soal tersedia)
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Jumlah Soal</label>
                    <input type="number" name="sections[{{ $i }}][question_count]"
                           value="{{ $sec['question_count'] ?? 10 }}"
                           class="form-input" min="1" max="100" required>
                </div>
                <div>
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="sections[{{ $i }}][duration]"
                           value="{{ $sec['duration'] ?? 30 }}"
                           class="form-input" min="1" max="180" required>
                </div>
                <div style="padding-bottom:2px;">
                    <button type="button" onclick="removeSection(this)"
                            style="padding:10px 12px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Summary row --}}
        <div style="padding:14px 16px;background:#F0FDF4;border-radius:10px;border:1px solid #A7F3D0;display:flex;gap:20px;">
            <div>
                <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Total Soal</div>
                <div style="font-size:18px;font-weight:800;color:#059669;" id="total-questions">—</div>
            </div>
            <div>
                <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Total Durasi Bagian</div>
                <div style="font-size:18px;font-weight:800;color:#059669;" id="total-duration-sections">—</div>
            </div>
        </div>
    </div>

    {{-- Submit --}}
    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">
            {{ isset($package) ? '💾 Simpan Perubahan' : '📦 Buat Paket Tes' }}
        </button>
    </div>
</form>
</div>

@push('scripts')
<script>
    let sectionCount = {{ count($sections) }};
    @php
        $categoriesData = $categories->map(function($c) {
            return [
                'id'    => $c->id,
                'name'  => $c->name,
                'color' => $c->color,
                'count' => $c->activeQuestions->count(),
            ];
        })->values();
    @endphp
    const categories = @json($categoriesData);

    function addSection() {
        const list = document.getElementById('sections-list');
        const div  = document.createElement('div');
        div.className = 'section-row';
        div.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:12px;padding:16px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0;';

        let opts = '<option value="">-- Pilih Kategori --</option>';
        categories.forEach(c => {
            opts += `<option value="${c.id}" data-count="${c.count}">${c.name} (${c.count} soal tersedia)</option>`;
        });

        div.innerHTML = `
            <div>
                <label class="form-label">Kategori</label>
                <select name="sections[${sectionCount}][category_id]" class="form-input" required onchange="updateCategoryInfo(this)">${opts}</select>
            </div>
            <div>
                <label class="form-label">Jumlah Soal</label>
                <input type="number" name="sections[${sectionCount}][question_count]" value="10" class="form-input" min="1" max="100" required>
            </div>
            <div>
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="sections[${sectionCount}][duration]" value="30" class="form-input" min="1" max="180" required>
            </div>
            <div style="padding-bottom:2px;">
                <button type="button" onclick="removeSection(this)"
                        style="padding:10px 12px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
            </div>
        `;
        list.appendChild(div);
        sectionCount++;
        recalcTotals();
    }

    function removeSection(btn) {
        const rows = document.querySelectorAll('.section-row');
        if (rows.length <= 1) { alert('Minimal 1 bagian tes'); return; }
        btn.closest('.section-row').remove();
        recalcTotals();
    }

    function recalcTotals() {
        let totalQ = 0, totalD = 0;
        document.querySelectorAll('.section-row').forEach(row => {
            const q = parseInt(row.querySelector('input[name$="[question_count]"]')?.value) || 0;
            const d = parseInt(row.querySelector('input[name$="[duration]"]')?.value) || 0;
            totalQ += q;
            totalD += d;
        });
        document.getElementById('total-questions').textContent = totalQ + ' soal';
        document.getElementById('total-duration-sections').textContent = totalD + ' menit';
    }

    function updateCategoryInfo(select) {
        recalcTotals();
    }

    // Bind change events on existing inputs
    document.querySelectorAll('.section-row input').forEach(el => {
        el.addEventListener('input', recalcTotals);
    });

    // Init
    recalcTotals();
</script>
@endpush
@endsection