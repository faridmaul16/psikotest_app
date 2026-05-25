<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestPackage;
use App\Models\TestPackageSection;
use App\Models\TestCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestPackageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        $packages = TestPackage::with(['sections.category', 'creator'])
            ->orderByDesc('created_at')->paginate(15);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $categories = TestCategory::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.packages.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                     => 'required|string|max:200',
            'total_duration'           => 'required|integer|min:5',
            'passing_score'            => 'required|integer|between:0,100',
            'sections'                 => 'required|array|min:1',
            'sections.*.category_id'   => 'required|exists:test_categories,id',
            'sections.*.question_count'=> 'required|integer|min:1',
            'sections.*.duration'      => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $package = TestPackage::create([
                ...$request->only([
                    'name', 'description', 'total_duration', 'passing_score',
                    'randomize_questions', 'show_result_to_candidate', 'allow_review',
                ]),
                'code'       => 'PKG-' . strtoupper(Str::random(8)),
                'is_active'  => true,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->sections as $i => $section) {
                TestPackageSection::create([
                    'package_id'     => $package->id,
                    'category_id'    => $section['category_id'],
                    'question_count' => $section['question_count'],
                    'duration'       => $section['duration'],
                    'sort_order'     => $i,
                ]);
            }
        });

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket tes berhasil dibuat!');
    }

    public function show(TestPackage $package)
    {
        $package->load(['sections.category', 'sessions', 'creator']);
        return view('admin.packages.show', compact('package'));
    }

    public function edit(TestPackage $package)
    {
        $package->load('sections');
        $categories = TestCategory::where('is_active', true)->get();
        return view('admin.packages.edit', compact('package', 'categories'));
    }

    public function update(Request $request, TestPackage $package)
    {
        $request->validate([
            'name'           => 'required|string|max:200',
            'total_duration' => 'required|integer|min:5',
            'passing_score'  => 'required|integer|between:0,100',
        ]);

        DB::transaction(function () use ($request, $package) {
            $package->update($request->only([
                'name', 'description', 'total_duration', 'passing_score',
                'randomize_questions', 'show_result_to_candidate', 'allow_review', 'is_active',
            ]));

            if ($request->sections) {
                $package->sections()->delete();
                foreach ($request->sections as $i => $section) {
                    TestPackageSection::create([
                        'package_id'     => $package->id,
                        'category_id'    => $section['category_id'],
                        'question_count' => $section['question_count'],
                        'duration'       => $section['duration'],
                        'sort_order'     => $i,
                    ]);
                }
            }
        });

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket tes berhasil diperbarui!');
    }

    // public function destroy(TestPackage $package)
    // {
    //     if ($package->sessions()->count() > 0) {
    //         return back()->with('error', 'Tidak bisa menghapus paket yang sudah digunakan.');
    //     }
    //     $package->delete();
    //     return back()->with('success', 'Paket tes berhasil dihapus.');
    // }

    public function destroy(TestPackage $package)
    {
        if ($package->sessions()->count() > 0) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Tidak bisa menghapus paket yang sudah digunakan.');
        }

        $package->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket tes berhasil dihapus.');
    }
}