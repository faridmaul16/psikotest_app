<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    // Tipe yang tidak butuh pilihan jawaban manual
    private array $noOptionsTypes = ['essay', 'likert'];

    // Tipe yang butuh correct_option
    private array $requiresCorrectOption = ['multiple_choice', 'true_false'];

    // ─────────────────────────────────────────────────────────────
    // INDEX
    // ─────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Question::with('category')->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('search')) {
            $query->where('question_text', 'like', "%{$request->search}%");
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $questions  = $query->orderBy('category_id')->orderBy('sort_order')->paginate(20)->withQueryString();
        $categories = TestCategory::where('is_active', true)
            ->withCount(['questions' => fn($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('admin.questions.index', compact('questions', 'categories'));
    }

    // ─────────────────────────────────────────────────────────────
    // CREATE
    // ─────────────────────────────────────────────────────────────
    public function create()
    {
        $categories = TestCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.questions.create', compact('categories'));
    }

    // ─────────────────────────────────────────────────────────────
    // STORE
    // ─────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'category_id'          => 'required|exists:test_categories,id',
            'question_text'        => 'required|string',
            'question_type'        => 'required|in:multiple_choice,true_false,essay,likert,matrix,opinion,disc_matrix',
            'point'                => 'required|integer|min:1',
            'difficulty'           => 'required|integer|between:1,3',
            'options'              => 'required_unless:question_type,essay,likert|array|min:2',
            'options.*.text'       => 'nullable|string',
            'options.*.image'      => 'nullable|image|max:3072',
            'options.*.score_p'    => 'nullable|numeric|min:0',
            'options.*.score_k'    => 'nullable|numeric|min:0',
            'correct_option'       => 'required_if:question_type,multiple_choice,true_false',
            'question_image'       => 'nullable|image|max:3072',
            'explanation'          => 'nullable|string',
        ]);

        // Validasi: opsi harus punya teks atau gambar (kecuali essay & likert)
        if ($request->options && !in_array($request->question_type, $this->noOptionsTypes)) {
            foreach ($request->options as $i => $opt) {
                $hasText  = !empty($opt['text']);
                $hasImage = $request->hasFile("options.{$i}.image");
                if (!$hasText && !$hasImage) {
                    return back()->withInput()->withErrors([
                        "options.{$i}" => 'Pilihan ' . chr(65 + $i) . ' harus memiliki teks atau gambar.',
                    ]);
                }
            }
        }

        DB::transaction(function () use ($request) {
            $imagePath = null;
            if ($request->hasFile('question_image')) {
                $imagePath = $request->file('question_image')->store('questions', 'public');
            }

            $question = Question::create([
                'category_id'    => $request->category_id,
                'question_text'  => $request->question_text,
                'question_type'  => $request->question_type,
                'question_image' => $imagePath,
                'point'          => $request->point,
                'difficulty'     => $request->difficulty,
                'explanation'    => $request->explanation,
                'is_active'      => true,
                'created_by'     => auth()->id(),
            ]);

            if ($request->options && !in_array($request->question_type, $this->noOptionsTypes)) {
                $this->saveOptions($request, $question, isUpdate: false);
            }
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    // ─────────────────────────────────────────────────────────────
    // SHOW
    // ─────────────────────────────────────────────────────────────
    public function show(Question $question)
    {
        $question->load('options', 'category');
        return view('admin.questions.show', compact('question'));
    }

    // ─────────────────────────────────────────────────────────────
    // EDIT
    // ─────────────────────────────────────────────────────────────
    public function edit(Question $question)
    {
        $question->load('options');
        $categories = TestCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.questions.edit', compact('question', 'categories'));
    }

    // ─────────────────────────────────────────────────────────────
    // UPDATE
    // ─────────────────────────────────────────────────────────────
    public function update(Request $request, Question $question)
    {
        $request->validate([
            'category_id'          => 'required|exists:test_categories,id',
            'question_text'        => 'required|string',
            'question_type'        => 'required|in:multiple_choice,true_false,essay,likert,matrix,opinion,disc_matrix',
            'point'                => 'required|integer|min:1',
            'difficulty'           => 'required|integer|between:1,3',
            'question_image'       => 'nullable|image|max:3072',
            'options.*.text'       => 'nullable|string',
            'options.*.image'      => 'nullable|image|max:3072',
            'options.*.score_p'    => 'nullable|numeric|min:0',
            'options.*.score_k'    => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $question) {
            $imagePath = $question->question_image;

            if ($request->hasFile('question_image')) {
                if ($imagePath) Storage::disk('public')->delete($imagePath);
                $imagePath = $request->file('question_image')->store('questions', 'public');
            }
            if ($request->boolean('remove_question_image') && $imagePath) {
                Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }

            $question->update([
                'category_id'    => $request->category_id,
                'question_text'  => $request->question_text,
                'question_type'  => $request->question_type,
                'question_image' => $imagePath,
                'point'          => $request->point,
                'difficulty'     => $request->difficulty,
                'explanation'    => $request->explanation,
            ]);

            if ($request->options && !in_array($request->question_type, $this->noOptionsTypes)) {
                $question->options()->delete();
                $this->saveOptions($request, $question, isUpdate: true);
            }
        });

        return redirect()->route('admin.questions.index')
            ->with('success', 'Soal berhasil diperbarui!');
    }

    // ─────────────────────────────────────────────────────────────
    // HELPER: simpan opsi (shared antara store & update)
    // ─────────────────────────────────────────────────────────────
    private function saveOptions(Request $request, Question $question, bool $isUpdate): void
    {
        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];
        $type   = $request->question_type;

        foreach ($request->options as $i => $opt) {
            // ── Gambar opsi ──────────────────────────────────
            $optionImagePath = null;

            if ($request->hasFile("options.{$i}.image")) {
                $optionImagePath = $request->file("options.{$i}.image")
                    ->store('questions/options', 'public');
            } elseif ($isUpdate && !empty($opt['existing_image'])) {
                $optionImagePath = $opt['existing_image'];
            }

            if ($isUpdate && !empty($opt['remove_image']) && !empty($opt['existing_image'])) {
                Storage::disk('public')->delete($opt['existing_image']);
                $optionImagePath = null;
            }

            // ── is_correct & score_value per tipe ───────────
            $isCorrect  = false;
            $scoreValue = 0;

            if (in_array($type, $this->requiresCorrectOption)) {
                $isCorrect  = ((int) $request->correct_option === $i);
                $scoreValue = 0;
            } elseif ($type !== 'disc_matrix') {
                // opinion / weighted
                $isCorrect  = false;
                $scoreValue = (float) ($opt['score_value'] ?? 0);
            }
            // disc_matrix: is_correct = false, score_value = 0
            // bobot P & K disimpan di dalam option_text sebagai JSON

            // ── option_text: plain string atau JSON untuk DISC ──
            if ($type === 'disc_matrix') {
                $optionText = json_encode([
                    'text'    => $opt['text'] ?? '',
                    'score_p' => (float) ($opt['score_p'] ?? 0),
                    'score_k' => (float) ($opt['score_k'] ?? 0),
                ]);
            } else {
                $optionText = $opt['text'] ?? null;
            }

            QuestionOption::create([
                'question_id'  => $question->id,
                'option_label' => $labels[$i] ?? chr(65 + $i),
                'option_text'  => $optionText,
                'option_image' => $optionImagePath,
                'is_correct'   => $isCorrect,
                'score_value'  => $scoreValue,
                'sort_order'   => $i,
            ]);
        }
    }

    // ─────────────────────────────────────────────────────────────
    // DESTROY
    // ─────────────────────────────────────────────────────────────
    public function destroy(Question $question)
    {
        $question->delete();
        return back()->with('success', 'Soal berhasil dihapus!');
    }

    // ─────────────────────────────────────────────────────────────
    // IMPORT
    // ─────────────────────────────────────────────────────────────
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv|max:5120']);
        // TODO: Excel::import(new QuestionsImport, $request->file('file'));
        return back()->with('success', 'Soal berhasil diimpor!');
    }
}