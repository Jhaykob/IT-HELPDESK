<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // Save a new one
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:categories']);

        Category::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
            'is_active' => true
        ]);

        return back()->with('status', 'Category created!');
    }

    // Toggle Active/Inactive (Soft Delete logic)
    /*
    public function destroy(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('status', 'Category status updated!');
    }
        */

    // 1. New Logic: Permanently Delete (Safely)
    public function destroy(Category $category)
    {
        // Check if tickets exist
        if ($category->tickets()->count() > 0) {
            return back()->with('error', 'Cannot delete this category because tickets are assigned to it. Please disable it instead.');
        }

        $category->delete();
        return back()->with('status', 'Category permanently deleted.');
    }

    // 2. Separate Logic: Toggle Visibility
    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('status', 'Category status updated!');
    }
}
