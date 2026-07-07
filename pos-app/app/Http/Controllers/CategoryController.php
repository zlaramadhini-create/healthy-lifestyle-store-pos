<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::withCount('products')

                      ->when($search, function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    })

                    ->orderByRaw("
                        CASE name
                             WHEN 'Healthy Food' THEN 1
                             WHEN 'Healthy Drink' THEN 2
                             WHEN 'Supplement' THEN 3
                             WHEN 'Organic Snacks' THEN 4
                             ELSE 5
                        END
                    ")

                    ->get();

        $totalCategories = Category::count();

        return view('categories.index', compact(
            'categories',
            'search',
            'totalCategories'
        ));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function show(Category $category)
    {
        return redirect()->route('categories.index');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}