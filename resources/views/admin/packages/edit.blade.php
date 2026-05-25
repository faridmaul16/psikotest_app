@extends('layouts.admin')
@section('title', 'Edit Paket Tes')
@section('page-title', 'Edit Paket Tes')
@section('page-subtitle', $package->name . ' · ' . $package->code)

@section('content')
<div style="max-width:820px;">
<form method="POST" action="{{ route('admin.packages.update', $package) }}">
    @csrf
    @method('PUT')

    {{-- Info Umum --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            📦 Informasi Paket
        </h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div style="grid-column:1/-1;">
                <label class="form-label">Nama Paket <span style="color:red">*</span></label>
                <input type="text" name="name" value="{{ old('name', $package->name) }}"
                       class="form-input" required>
            </div>
            <div style="grid-column:1/-1;">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-input">{{ old('description', $package->description) }}</textarea>
            </div>
            <div>
                <label class="form-label">Total Durasi (menit) <span style="color:red">*</span></label>
                <input type="number" name="total_duration" value="{{ old('total_duration', $package->total_duration) }}"
                       class="form-input" min="5" max="480" required>
            </div>
            <div>
                <label class="form-label">Nilai Lulus (%) <span style="color:red">*</span></label>
                <input type="number" name="passing_score" value="{{ old('passing_score', $package->passing_score) }}"
                       class="form-input" min="0" max="100" required>
            </div>
        </div>
    </div>

    {{-- Pengaturan --}}
    <div class="card" style="margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            ⚙️ Pengaturan Ujian
        </h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
            @foreach([
                ['randomize_questions',       $package->randomize_questions,       '🔀 Acak Urutan Soal',              'Soal tampil dalam urutan acak untuk setiap peserta'],
                ['show_result_to_candidate',  $package->show_result_to_candidate,  '👁 Tampilkan Hasil ke Kandidat',   'Kandidat dapat melihat skor jika disetujui HR'],
                ['allow_review',              $package->allow_review,              '↩ Izinkan Review Jawaban',         'Peserta dapat kembali ke soal sebelumnya'],
                ['is_active',                 $package->is_active,                 '✅ Paket Aktif',                   'Paket dapat digunakan untuk membuat sesi ujian'],
            ] as [$name, $checked, $label, $desc])
            <label style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;background:#F8FAFC;border-radius:12px;cursor:pointer;">
                <div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $label }}</div>
                    <div style="font-size:12px;color:#94A3B8;margin-top:2px;">{{ $desc }}</div>
                </div>
                <input type="checkbox" name="{{ $name }}" value="1"
                       {{ old($name, $checked) ? 'checked' : '' }}
                       style="width:18px;height:18px;accent-color:#3B82F6;">
            </label>
            @endforeach
        </div>
    </div>

    {{-- Sections --}}
    <div class="card" style="margin-bottom:20px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
            <h3 style="font-size:15px;font-weight:800;color:#1E293B;">📂 Bagian Tes (Sections)</h3>
            <button type="button" onclick="addSection()" class="btn btn-secondary" style="font-size:13px;">+ Tambah Bagian</button>
        </div>

        <div id="sections-list">
            @foreach($package->sections as $i => $section)
            <div class="section-row" style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:12px;padding:16px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0;">
                <div>
                    <label class="form-label">Kategori</label>
                    <select name="sections[{{ $i }}][category_id]" class="form-input" required>
                        <option value="">-- Pilih --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $section->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->activeQuestions->count() }} soal)
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Jumlah Soal</label>
                    <input type="number" name="sections[{{ $i }}][question_count]"
                           value="{{ $section->question_count }}"
                           class="form-input" min="1" max="100" required onchange="recalcTotals()">
                </div>
                <div>
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number" name="sections[{{ $i }}][duration]"
                           value="{{ $section->duration }}"
                           class="form-input" min="1" max="180" required onchange="recalcTotals()">
                </div>
                <div style="padding-bottom:2px;">
                    <button type="button" onclick="removeSection(this)"
                            style="padding:10px 12px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;cursor:pointer;font-size:14px;">✕</button>
                </div>
            </div>
            @endforeach
        </div>

        <div style="padding:14px 16px;background:#F0FDF4;border-radius:10px;border:1px solid #A7F3D0;display:flex;gap:20px;margin-top:8px;">
            <div>
                <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Total Soal</div>
                <div style="font-size:18px;font-weight:800;color:#059669;" id="total-questions">{{ $package->total_questions }} soal</div>
            </div>
            <div>
                <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Total Durasi Bagian</div>
                <div style="font-size:18px;font-weight:800;color:#059669;" id="total-duration-sections">{{ $package->sections->sum('duration') }} menit</div>
            </div>
        </div>
    </div>

    {{-- <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('admin.packages.show', $package) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
    </div> --}}
    <div style="display:flex;gap:12px;justify-content:space-between;align-items:center;">

        {{-- DELETE --}}
        <form action="{{ route('admin.packages.destroy', $package) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus paket tes ini?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger"
                    style="background:#EF4444;color:white;border:none;">
                🗑 Hapus
            </button>
        </form>

        {{-- RIGHT BUTTON --}}
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.packages.show', $package) }}"
            class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                💾 Simpan Perubahan
            </button>
        </div>

    </div>
</form>
</div>

@push('scripts')
<script>
    let sectionCount = {{ $package->sections->count() }};
    const categories = @json($categories->map(fn($c) => ['id'=>$c->id,'name'=>$c->name,'count'=>$c->activeQuestions->count()]));

    function addSection() {
        const list = document.getElementById('sections-list');
        const div  = document.createElement('div');
        div.className = 'section-row';
        div.style.cssText = 'display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:10px;align-items:end;margin-bottom:12px;padding:16px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0;';
        let opts = '<option value="">-- Pilih --</option>';
        categories.forEach(c => { opts += `<option value="${c.id}">${c.name} (${c.count} soal)</option>`; });
        div.innerHTML = `
            <div><label class="form-label">Kategori</label>
                <select name="sections[${sectionCount}][category_id]" class="form-input" required>${opts}</select></div>
            <div><label class="form-label">Jumlah Soal</label>
                <input type="number" name="sections[${sectionCount}][question_count]" value="10" class="form-input" min="1" required onchange="recalcTotals()"></div>
            <div><label class="form-label">Durasi (menit)</label>
                <input type="number" name="sections[${sectionCount}][duration]" value="30" class="form-input" min="1" required onchange="recalcTotals()"></div>
            <div style="padding-bottom:2px;">
                <button type="button" onclick="removeSection(this)" style="padding:10px 12px;background:#FEE2E2;color:#DC2626;border:none;border-radius:8px;cursor:pointer;font-size:14px;">✕</button></div>`;
        list.appendChild(div);
        sectionCount++;
        recalcTotals();
    }

    function removeSection(btn) {
        if (document.querySelectorAll('.section-row').length <= 1) { alert('Minimal 1 bagian'); return; }
        btn.closest('.section-row').remove();
        recalcTotals();
    }

    function recalcTotals() {
        let q = 0, d = 0;
        document.querySelectorAll('.section-row').forEach(row => {
            q += parseInt(row.querySelector('input[name$="[question_count]"]')?.value) || 0;
            d += parseInt(row.querySelector('input[name$="[duration]"]')?.value) || 0;
        });
        document.getElementById('total-questions').textContent = q + ' soal';
        document.getElementById('total-duration-sections').textContent = d + ' menit';
    }
</script>
@endpush
@endsection
