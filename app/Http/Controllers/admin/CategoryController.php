<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori
     */
    public function index()
    {
        $categories = Category::paginate(5);

        return view('pages.admin.category', [
            'categories' => $categories,
        ]);
    }

    /**
     * Menyimpan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('admin.category')
            ->with('success', 'Successfully created category');
    }

    /**
     * Update
     */
    public function update(Request $request, string $category_id)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string|max:255',
        ]);

        $category = Category::find($category_id);

        if ($category) {
            $category->update($validated);
            return redirect()->route('admin.category')
                ->with('success', 'Successfully updated category');
        }

        return redirect()->route('admin.category')
            ->with('error', 'Category not found');
    }

    /**
     * Delete
     */
    public function destroy(string $category_id)
    {
        $category = Category::find($category_id);

        if ($category) {
            $category->delete();
            return redirect()->route('admin.category')
                ->with('success', 'Successfully deleted category');
        }

        return redirect()->route('admin.category')
            ->with('error', 'Category not found');
    }
}