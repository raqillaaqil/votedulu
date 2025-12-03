<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\CategoriesExport;
use Maatwebsite\Excel\Facades\Excel;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7'
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color ?? '#6c757d'
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dibuat!');
    }

    public function show(Category $category)
    {
        $category->loadCount('polls');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7'
        ]);

        $category->update($request->all());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(Category $category)
    {
        // Cek apakah kategori digunakan oleh polling
        if ($category->polls()->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang sedang digunakan!');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    // SOFT DELETE FEATURES
    public function trash()
    {
        $trashedCategories = Category::onlyTrashed()->latest()->get();
        return view('admin.categories.trash', compact('trashedCategories'));
    }

    public function restore($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('admin.categories.trash')
            ->with('success', 'Kategori berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

        return redirect()->route('admin.categories.trash')
            ->with('success', 'Kategori berhasil dihapus permanen!');
    }

    // EXPORT FEATURES
    public function exportExcel()
    {
        // Implementasi export Excel nanti
        return redirect()->back()
            ->with('info', 'Fitur export Excel akan segera tersedia!');
    }

    public function exportCsv()
    {
        // Implementasi export CSV nanti
        return redirect()->back()
            ->with('info', 'Fitur export CSV akan segera tersedia!');
    }
}