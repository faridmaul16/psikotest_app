<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $categories = TestCategory::withCount('questions')
            ->orderBy('sort_order')
            ->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'code'         => 'required|string|max:20|unique:test_categories,code',
            // Tambah opinion ke allowed scoring types
            'scoring_type' => 'required|in:correct_answer,likert,weighted,opinion',
            'color'        => 'required|string|max:10',
            'description'  => 'nullable|string|max:500',
            'sort_order'   => 'nullable|integer|min:0',
            'icon'         => 'nullable|string|max:10',
        ]);

        TestCategory::create(array_merge(
            $request->only(['name', 'code', 'description', 'color', 'scoring_type', 'sort_order', 'icon']),
            ['is_active' => true, 'created_by' => auth()->id()]
        ));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(TestCategory $category)
    {
        return view('admin.categories.create', compact('category'));
    }

    public function update(Request $request, TestCategory $category)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'code'         => 'required|string|max:20|unique:test_categories,code,' . $category->id,
            'scoring_type' => 'required|in:correct_answer,likert,weighted,opinion',
            'color'        => 'required|string|max:10',
            'description'  => 'nullable|string|max:500',
            'sort_order'   => 'nullable|integer|min:0',
            'icon'         => 'nullable|string|max:10',
        ]);

        $category->update($request->only([
            'name', 'code', 'description', 'color',
            'scoring_type', 'sort_order', 'is_active', 'icon',
        ]));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(TestCategory $category)
    {
        if ($category->questions()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki soal. Hapus atau pindahkan soal terlebih dahulu.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
