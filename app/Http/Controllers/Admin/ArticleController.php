<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    // 1. List all articles
    public function index()
    {
        $articles = Article::with('category', 'user')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    // 2. Show the "Write New Article" form
    public function create()
    {
        $categories = Category::all();
        return view('admin.articles.create', compact('categories'));
    }

    // 3. Save the new article
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
            'is_published' => $request->has('is_published'), // Checkbox logic
        ]);

        return redirect()->route('admin.articles.index')->with('status', 'Article created!');
    }

    // 4. Show the "Edit" form
    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    // 5. Update the article
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.articles.index')->with('status', 'Article updated!');
    }

    // 6. Delete article
    public function destroy(Article $article)
    {
        $article->delete();
        return back()->with('status', 'Article deleted.');
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');

            // Generate a unique name (e.g., 170655_screenshot.png)
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

            // MOVE the file directly to public/uploads
            $file->move(public_path('uploads'), $filename);

            // Return the direct URL
            return response()->json([
                'url' => asset('uploads/' . $filename)
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
