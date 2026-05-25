<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Soal {{ $number }} — Psikotes Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }

        body {
            background: #F1F5F9;
        }

        .option-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 20px;
            border: 2px solid #E2E8F0;
            border-radius: 14px;
            cursor: pointer;
            transition: all .2s;
            background: white;
            margin-bottom: 10px;
            user-select: none;
            position: relative;
        }

        .option-card:hover {
            border-color: #3B82F6;
            background: #EFF6FF;
        }

        .option-card.selected {
            border-color: #3B82F6;
            background: linear-gradient(135deg, #EFF6FF, #F0FAFB);
        }

        .option-label {
            min-width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #64748B;
            transition: all .2s;
            flex-shrink: 0;
        }

        .option-card.selected .option-label {
            background: #3B82F6;
            color: white;
        }

        /* Timer */
        .timer-ring {
            transition: stroke-dashoffset 1s linear;
        }

        .timer-warning {
            stroke: #F59E0B;
        }

        .timer-danger {
            stroke: #EF4444;
            animation: blink 0.5s infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.6
            }
        }

        /* Progress dots */
        .q-dot {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all .15s;
        }

        .q-dot.current {
            background: #3B82F6;
            color: white;
            transform: scale(1.1);
        }

        .q-dot.answered {
            background: #10B981;
            color: white;
        }

        .q-dot.skipped {
            background: #E2E8F0;
            color: #64748B;
        }

        .q-dot.unanswered {
            background: white;
            color: #94A3B8;
            border: 1.5px solid #E2E8F0;
        }

        /* Likert scale */
        .likert-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .likert-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: #64748B;
            transition: all .2s;
            background: white;
        }

        .likert-circle:hover {
            border-color: #3B82F6;
            color: #3B82F6;
        }

        .likert-circle.selected {
            background: #3B82F6;
            border-color: #3B82F6;
            color: white;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(30px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        .question-area {
            animation: slideIn .25s ease;
        }

        /* Anti-cheat overlay */
        #focus-warning {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            text-align: center;
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body>

    {{-- Anti-cheat overlay --}}
    <div id="focus-warning" class="flex">
        <div style="max-width:400px;padding:40px;">
            <div style="font-size:48px;margin-bottom:16px;">⚠️</div>
            <h2 style="font-size:24px;font-weight:800;margin-bottom:8px;">Peringatan!</h2>
            <p style="color:#94A3B8;margin-bottom:24px;">Anda mendeteksi meninggalkan halaman ujian. Tindakan ini
                tercatat sebagai pelanggaran.</p>
            <p id="switch-count" style="color:#F87171;font-weight:700;font-size:14px;margin-bottom:24px;"></p>
            <button onclick="returnToTest()"
                style="background:#3B82F6;color:white;border:none;padding:12px 32px;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;">
                Kembali ke Ujian
            </button>
        </div>
    </div>

    {{-- Header --}}
    <header
        style="background:white;border-bottom:1px solid #E2E8F0;padding:0 24px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:20;">
        <div>
            <div style="font-weight:800;color:#1E293B;font-size:15px;">{{ $sc->session->session_name }}</div>
            <div style="color:#64748B;font-size:12px;">{{ $sc->candidate->name }}</div>
        </div>

        {{-- Timer --}}
        <div style="display:flex;align-items:center;gap:8px;">
            <svg width="48" height="48" viewBox="0 0 48 48" style="transform:rotate(-90deg);">
                <circle cx="24" cy="24" r="20" fill="none" stroke="#E2E8F0" stroke-width="4" />
                <circle id="timer-ring" cx="24" cy="24" r="20" fill="none" stroke="#3B82F6"
                    stroke-width="4" stroke-dasharray="{{ 2 * M_PI * 20 }}" stroke-dashoffset="0"
                    stroke-linecap="round" />
            </svg>
            <div style="text-align:center;">
                <div id="timer-display"
                    style="font-family:'DM Mono',monospace;font-size:20px;font-weight:700;color:#1E293B;letter-spacing:-1px;">
                    {{ gmdate('H:i:s', $remainingSeconds) }}
                </div>
                <div style="font-size:11px;color:#94A3B8;">sisa waktu</div>
            </div>
        </div>

        {{-- Progress --}}
        <div style="text-align:right;">
            <div style="font-size:13px;color:#64748B;">Soal <span
                    style="font-weight:800;color:#1E293B;">{{ $number }}</span> dari <span
                    style="font-weight:800;">{{ $totalQ }}</span></div>
            <div style="background:#E2E8F0;border-radius:100px;height:6px;width:120px;margin-top:6px;overflow:hidden;">
                <div
                    style="height:100%;width:{{ ($number / $totalQ) * 100 }}%;background:linear-gradient(90deg,#3B82F6,#8B5CF6);border-radius:100px;">
                </div>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <div style="max-width:860px;margin:0 auto;padding:32px 24px;display:grid;grid-template-columns:1fr 220px;gap:24px;">

        {{-- Question area --}}
        <div class="question-area">
            <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:32px;margin-bottom:20px;">
                {{-- Category badge --}}
                <div style="display:flex;align-items:center;gap-8px;margin-bottom:20px;">
                    <span
                        style="background:{{ $question->category->color }}20;color:{{ $question->category->color }};padding:4px 12px;border-radius:100px;font-size:12px;font-weight:700;">
                        {{ $question->category->name }}
                    </span>
                    <span style="color:#94A3B8;font-size:12px;margin-left:8px;">
                        {{ $question->difficulty_label }} · {{ $question->point }} poin
                    </span>
                </div>

                {{-- Question text --}}
                <p style="font-size:17px;line-height:1.7;color:#1E293B;font-weight:500;margin-bottom:24px;">
                    {{ $question->question_text }}
                </p>

                @if ($question->question_image)
                    <img src="{{ asset('storage/' . $question->question_image) }}"
                        style="max-width:100%;border-radius:12px;margin-bottom:20px;border:1px solid #E2E8F0;">
                @endif
            </div>

            {{-- Answer options --}}
            <form id="answer-form" action="{{ route('peserta.test.answer', [$sc->invitation_token, $number]) }}"
                method="POST">
                @csrf

                @if ($question->question_type === 'multiple_choice' || $question->question_type === 'true_false')
                    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:24px;">
                        <p style="font-size:13px;font-weight:600;color:#64748B;margin-bottom:16px;">Pilih satu jawaban
                            yang paling tepat:</p>

                        {{-- Deteksi apakah ada opsi bergambar untuk layout yang sesuai --}}
                        @php
                            $hasAnyImage = $question->options->filter(fn($o) => $o->option_image)->count() > 0;
                            $allImage =
                                $question->options->filter(fn($o) => !$o->option_text && $o->option_image)->count() ===
                                $question->options->count();
                        @endphp

                        {{-- Grid layout jika semua opsi hanya gambar --}}
                        <div style="{{ $allImage ? 'display:grid;grid-template-columns:1fr 1fr;gap:12px;' : '' }}">
                            @foreach ($question->options as $option)
                                @php
                                    $isSelected = $existingAnswer?->selected_option_id === $option->id;
                                    $hasText = !empty($option->option_text);
                                    $hasImg = !empty($option->option_image);
                                    $imgOnly = !$hasText && $hasImg;
                                    $textOnly = $hasText && !$hasImg;
                                    $both = $hasText && $hasImg;
                                @endphp

                                <label class="option-card {{ $isSelected ? 'selected' : '' }}"
                                    onclick="selectOption(this, '{{ $option->id }}')"
                                    style="{{ $imgOnly ? 'flex-direction:column;align-items:center;text-align:center;padding:16px;' : '' }}">

                                    {{-- Label huruf: A / B / C / D --}}
                                    <div class="option-label" style="{{ $imgOnly ? 'margin-bottom:8px;' : '' }}">
                                        {{ $option->option_label }}
                                    </div>

                                    {{-- Konten opsi --}}
                                    <div style="flex:1;min-width:0;">

                                        {{-- Teks --}}
                                        @if ($hasText)
                                            <div
                                                style="font-size:15px;color:#1E293B;line-height:1.6;
                                        {{ $both ? 'margin-bottom:10px;' : '' }}">
                                                {{ $option->option_text }}
                                            </div>
                                        @endif

                                        {{-- Gambar --}}
                                        @if ($hasImg)
                                            <div
                                                style="{{ $both ? 'border-top:1px solid #E2E8F0;padding-top:10px;' : '' }}">
                                                <img src="{{ asset('storage/' . $option->option_image) }}"
                                                    alt="Gambar pilihan {{ $option->option_label }}"
                                                    style="max-width:100%;max-height:180px;object-fit:contain;border-radius:8px;display:block;
                                            {{ $imgOnly ? 'margin:0 auto;' : '' }}
                                            {{ $both ? 'margin-top:4px;' : '' }}"
                                                    loading="lazy">
                                            </div>
                                        @endif

                                        {{-- Fallback jika keduanya kosong --}}
                                        @if (!$hasText && !$hasImg)
                                            <div style="font-size:13px;color:#CBD5E1;font-style:italic;">— Kosong —
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Centang terpilih --}}
                                    @if ($isSelected)
                                        <div
                                            style="position:absolute;top:10px;right:12px;width:20px;height:20px;background:#3B82F6;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                                                <path d="M2 6l3 3 5-5" stroke="white" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    @endif
                                </label>
                            @endforeach
                        </div>

                        <input type="hidden" name="option_id" id="selected_option"
                            value="{{ $existingAnswer?->selected_option_id }}">
                    </div>
                @elseif($question->question_type === 'likert')
                    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:24px;">
                        <p style="font-size:13px;font-weight:600;color:#64748B;margin-bottom:20px;">Pilih skala yang
                            paling sesuai dengan Anda:</p>
                        <div
                            style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
                            <span style="font-size:12px;color:#94A3B8;flex:1;">Sangat Tidak Setuju</span>
                            <div style="display:flex;gap:12px;">
                                @foreach ([1, 2, 3, 4, 5] as $val)
                                    <div class="likert-option" onclick="selectLikert({{ $val }})">
                                        <div class="likert-circle {{ $existingAnswer?->likert_value === $val ? 'selected' : '' }}"
                                            id="likert-{{ $val }}">
                                            {{ $val }}
                                        </div>
                                        <span style="font-size:11px;color:#94A3B8;">{{ $val }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <span style="font-size:12px;color:#94A3B8;flex:1;text-align:right;">Sangat Setuju</span>
                        </div>
                        <input type="hidden" name="likert_value" id="likert_value"
                            value="{{ $existingAnswer?->likert_value }}">
                    </div>
                @elseif($question->question_type === 'essay')
                    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:24px;">
                        <label
                            style="display:block;font-size:13px;font-weight:600;color:#64748B;margin-bottom:12px;">Tuliskan
                            jawaban Anda:</label>
                        <textarea name="essay_answer" rows="6"
                            style="width:100%;padding:14px;border:1.5px solid #E2E8F0;border-radius:12px;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;resize:vertical;outline:none;color:#1E293B;"
                            placeholder="Ketik jawaban Anda di sini..." onfocus="this.style.borderColor='#3B82F6'"
                            onblur="this.style.borderColor='#E2E8F0'">{{ $existingAnswer?->essay_answer }}</textarea>
                    </div>
                @elseif($question->question_type === 'opinion')
                    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:24px;">
                        <p style="font-size:13px;font-weight:600;color:#64748B;margin-bottom:16px;">Pilih pilihan yang
                            paling sesuai:</p>
                        @foreach ($question->options as $option)
                            @php $isSelected = $existingAnswer?->selected_option_id === $option->id; @endphp
                            <label class="option-card {{ $isSelected ? 'selected' : '' }}"
                                onclick="selectOption(this, '{{ $option->id }}')">
                                <div class="option-label">{{ $option->option_label }}</div>
                                <div style="flex:1;">
                                    <div style="font-size:15px;color:#1E293B;">{{ $option->option_text }}</div>
                                </div>
                            </label>
                        @endforeach
                        <input type="hidden" name="option_id" id="selected_option"
                            value="{{ $existingAnswer?->selected_option_id }}">
                    </div>
                @elseif($question->question_type === 'disc_matrix')
                    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;padding:24px;">
                        <p style="font-size:13px;font-weight:600;color:#64748B;margin-bottom:16px;">
                            Pilih kolom <strong>P</strong> (Paling menggambarkan Anda) dan <strong>K</strong> (Kurang
                            menggambarkan Anda):
                        </p>
                        <div
                            style="display:grid;grid-template-columns:1fr 80px 80px;gap:8px;padding:8px 12px;
                    background:#F8FAFC;border-radius:8px;margin-bottom:8px;
                    font-size:12px;font-weight:700;color:#64748B;">
                            <div>Kata Sifat</div>
                            <div style="text-align:center;">P</div>
                            <div style="text-align:center;">K</div>
                        </div>
                        @foreach ($question->options as $option)
                            @php
                                $decoded = json_decode($option->option_text, true) ?? [];
                                $optText = $decoded['text'] ?? $option->option_text;
                                $selectedP = $existingAnswer?->disc_p_option_id === $option->id;
                                $selectedK = $existingAnswer?->disc_k_option_id === $option->id;
                            @endphp
                            <div
                                style="display:grid;grid-template-columns:1fr 80px 80px;gap:8px;align-items:center;
                        padding:10px 12px;border:1.5px solid #E2E8F0;border-radius:10px;margin-bottom:8px;">
                                <div style="font-size:14px;color:#1E293B;">{{ $optText }}</div>
                                <div style="text-align:center;">
                                    <input type="radio" name="disc_p" value="{{ $option->id }}"
                                        {{ $selectedP ? 'checked' : '' }}
                                        style="accent-color:#3B82F6;width:18px;height:18px;">
                                </div>
                                <div style="text-align:center;">
                                    <input type="radio" name="disc_k" value="{{ $option->id }}"
                                        {{ $selectedK ? 'checked' : '' }}
                                        style="accent-color:#EF4444;width:18px;height:18px;">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <input type="hidden" name="time_spent" id="time_spent" value="0">
                {{-- @if ($question->question_type === 'disc_matrix')
                    <input type="hidden" name="disc_p" id="disc_p_val"
                        value="{{ $existingAnswer?->disc_p_option_id }}">
                    <input type="hidden" name="disc_k" id="disc_k_val"
                        value="{{ $existingAnswer?->disc_k_option_id }}">
                @endif --}}
                {{-- Navigation buttons --}}
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;">
                    @if ($number > 1)
                        <a href="{{ route('peserta.test.question', [$sc->invitation_token, $number - 1]) }}"
                            style="display:inline-flex;align-items:center;gap:6px;padding:10px 20px;border-radius:10px;background:white;border:1.5px solid #E2E8F0;color:#64748B;font-size:14px;font-weight:600;text-decoration:none;transition:all .2s;"
                            onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                            ← Sebelumnya
                        </a>
                    @else
                        <div></div>
                    @endif

                    <button type="submit" id="next-btn"
                        style="display:inline-flex;align-items:center;gap:6px;padding:12px 24px;border-radius:10px;background:#3B82F6;color:white;font-size:14px;font-weight:700;border:none;cursor:pointer;transition:all .2s;"
                        onmouseover="this.style.background='#2563EB'" onmouseout="this.style.background='#3B82F6'">
                        @if ($number < $totalQ)
                            Simpan & Lanjut →
                        @else
                            Selesaikan Ujian ✓
                        @endif
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar: question map --}}
        <div>
            <div
                style="background:white;border-radius:16px;border:1px solid #E2E8F0;padding:20px;position:sticky;top:80px;">
                <h4 style="font-size:13px;font-weight:700;color:#475569;margin-bottom:12px;">Navigasi Soal</h4>
                <div style="display:grid;grid-template-columns:repeat(5, 1fr);gap:5px;margin-bottom:16px;">
                    @for ($i = 1; $i <= $totalQ; $i++)
                        <a href="{{ route('peserta.test.question', [$sc->invitation_token, $i]) }}"
                            class="q-dot {{ $i === $number ? 'current' : 'unanswered' }}"
                            style="text-decoration:none;">{{ $i }}</a>
                    @endfor
                </div>

                <div style="border-top:1px solid #F1F5F9;padding-top:12px;">
                    <div
                        style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748B;margin-bottom:4px;">
                        <div style="width:12px;height:12px;background:#3B82F6;border-radius:4px;"></div>
                        Soal ini
                    </div>
                    <div
                        style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748B;margin-bottom:4px;">
                        <div style="width:12px;height:12px;background:#10B981;border-radius:4px;"></div>
                        Sudah dijawab
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748B;">
                        <div
                            style="width:12px;height:12px;background:#E2E8F0;border-radius:4px;border:1px solid #CBD5E1;">
                        </div>
                        Belum dijawab
                    </div>
                </div>

                {{-- Submit button --}}
                <button onclick="confirmFinish()"
                    style="width:100%;margin-top:16px;padding:10px;background:#FEE2E2;color:#DC2626;border:none;border-radius:10px;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s;"
                    onmouseover="this.style.background='#FECACA'" onmouseout="this.style.background='#FEE2E2'">
                    ⚑ Akhiri Ujian
                </button>
            </div>
        </div>
    </div>

    {{-- Finish confirm modal --}}
    <div id="finish-modal"
        style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:100;align-items:center;justify-content:center;">
        <div style="background:white;border-radius:20px;padding:40px;max-width:400px;width:90%;text-align:center;">
            <div style="font-size:48px;margin-bottom:16px;">📋</div>
            <h2 style="font-size:22px;font-weight:800;color:#1E293B;margin-bottom:8px;">Akhiri Ujian?</h2>
            <p style="color:#64748B;font-size:14px;margin-bottom:24px;">Pastikan semua soal telah dijawab. Setelah
                diakhiri, Anda tidak dapat mengubah jawaban.</p>
            <div style="display:flex;gap:12px;justify-content:center;">
                <button onclick="document.getElementById('finish-modal').style.display='none'"
                    style="padding:12px 24px;border-radius:10px;background:#F1F5F9;color:#475569;border:none;font-weight:600;cursor:pointer;">
                    Batal
                </button>
                <form action="{{ route('peserta.test.finish.post', $sc->invitation_token) }}" method="POST">
                    @csrf
                    <button type="submit"
                        style="padding:12px 24px;border-radius:10px;background:#DC2626;color:white;border:none;font-weight:700;cursor:pointer;">
                        Ya, Akhiri Ujian
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // ── Timer ─────────────────────────────────────
        let remaining = {{ $remainingSeconds }};
        const total = {{ $sc->session->package->total_duration * 60 }};
        const ring = document.getElementById('timer-ring');
        const display = document.getElementById('timer-display');
        const circumference = 2 * Math.PI * 20;

        function updateTimer() {
            if (remaining <= 0) {
                isSubmitting = true; // ← tambahkan ini
                document.getElementById('answer-form').submit();
                return;
            }

            const h = Math.floor(remaining / 3600);
            const m = Math.floor((remaining % 3600) / 60);
            const s = remaining % 60;
            display.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;

            const progress = remaining / total;
            ring.style.strokeDashoffset = circumference * (1 - progress);

            if (remaining <= 60) {
                ring.style.stroke = '#EF4444';
                ring.classList.add('timer-danger');
            } else if (remaining <= 300) {
                ring.style.stroke = '#F59E0B';
            }

            document.getElementById('time_spent').value = total - remaining;
            remaining--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);

        // ── Answer selection ─────────────────────────
        function selectOption(el, optionId) {
            document.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('selected_option').value = optionId;
        }

        function selectLikert(val) {
            for (let i = 1; i <= 5; i++) {
                document.getElementById('likert-' + i).classList.toggle('selected', i === val);
            }
            document.getElementById('likert_value').value = val;
        }

        // ── Anti-cheat ───────────────────────────────
        let switchCount = 0;
        let isSubmitting = false; // ← flag untuk ignore saat submit

        document.addEventListener('visibilitychange', function() {
            if (isSubmitting) return; // ← skip jika sedang submit

            if (document.hidden) {
                fetch('{{ route('peserta.test.tab-switch', $sc->invitation_token) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        switchCount = data.count;
                        document.getElementById('switch-count').textContent =
                            `Peringatan ke-${switchCount} dari 5 maksimum`;
                    });
            } else {
                if (document.getElementById('focus-warning').style.display !== 'none') return;
                document.getElementById('focus-warning').style.display = 'flex';
            }
        });

        function returnToTest() {
            document.getElementById('focus-warning').style.display = 'none';
        }

        // ── Finish modal ─────────────────────────────
        document.getElementById('answer-form').addEventListener('submit', function() {
            isSubmitting = true;
        });

        const finishForm = document.querySelector('#finish-modal form');
        if (finishForm) {
            finishForm.addEventListener('submit', function() {
                isSubmitting = true;
            });
        }
    </script>

</body>

</html>
