<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // index() — List all categories
    public function index()
    {
        // withCount('tasks') adds a task_count attribute to each category
        $categories = Category::withCount('tasks')->get();
        return view('categories.index', compact('categories'));
    }

    // create() — Show form to add a category
    public function create()
    {
        return view('categories.create');
    }

    // store() — Save new category
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name',
            'color' => 'required|string',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Category created!');
    }

    // edit() — Show edit form
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // update() — Save category changes
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name,' . $category->id,
            'color' => 'required|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Category updated!');
    }

    // destroy() — Delete a category
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted!');
    }
}
