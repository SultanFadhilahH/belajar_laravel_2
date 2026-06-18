<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
    $categories = Category::all();

    return view('categories.index', compact('categories'));
   }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        // Validasi unik untuk nama dan slug
        $validated = $request->validate([
            'name' => 'required|string|max:200|unique:categories,name',
            'slug' => 'required|string|max:200|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        // Validasi unik kecuali untuk ID kategori yang sedang di-edit
        $validated = $request->validate([
            'name' => 'required|string|max:200|unique:categories,name,' . $category->id,
            'slug' => 'required|string|max:200|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(Category $category)
    {
        // Constraint: kategori tidak dapat dihapus jika memiliki produk aktif
        // (Memanfaatkan scopeActive() milik Product yang ada di modul)
        if ($category->products()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori gagal dihapus karena masih memiliki produk.');
}

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
