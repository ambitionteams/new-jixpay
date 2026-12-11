<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('plans')->orderBy('sort')->get()]);
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category(['type' => 'product', 'icon' => 'box', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect(admin_url('categories'))->with('status', 'Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect(admin_url('categories'))->with('status', 'Category updated.');
    }

    public function destroy(Category $category)
    {
        abort_if($category->plans()->exists(), 422, 'Delete or move the plans in this category first.');
        $category->delete();

        return back()->with('status', 'Category deleted.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('categories')->ignore($category)],
            'type' => 'required|in:product,service',
            'icon' => 'required|string|max:40',
            'tagline' => 'nullable|string|max:190',
            'summary' => 'nullable|string|max:1000',
            'sort' => 'nullable|integer|min:0',
        ]);

        return $data + ['is_active' => $request->boolean('is_active'), 'sort' => $data['sort'] ?? 0];
    }
}
