<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;

class CategoryController extends Controller
{
        public function index() {
        $categories = Category::withCount('items')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'division_pj' => 'required',
        ]);

        Category::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Untuk halaman Edit
    public function edit($id) {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'division_pj' => 'required',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }
}
