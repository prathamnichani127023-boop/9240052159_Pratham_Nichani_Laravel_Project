<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('rooms')->latest()->paginate(10)]);
    }

    public function store(Request $r)
    {
        Category::create($r->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name',
            'description'   => 'nullable|string',
        ]));
        return back()->with('success', 'Category added.');
    }

    public function edit(Category $category) { return view('admin.categories.edit', compact('category')); }

    public function update(Request $r, Category $category)
    {
        $category->update($r->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name,' . $category->id,
            'description'   => 'nullable|string',
        ]));
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        if ($category->rooms()->exists()) {
            return back()->with('error', 'Cannot delete a category that has rooms.');
        }
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
