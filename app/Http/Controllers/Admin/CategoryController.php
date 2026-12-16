<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('expenses')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['color' => '#7D7870'])]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$category->name} sudah ditambahkan.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$category->name} sudah disimpan.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $used = $category->expenses()->count();

        if ($used > 0) {
            return back()->with('error', "Kategori {$category->name} dipakai {$used} pengeluaran, jadi tidak bisa dihapus.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$category->name} sudah dihapus.");
    }
}
