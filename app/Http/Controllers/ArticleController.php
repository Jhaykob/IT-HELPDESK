<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // 1. Show the Knowledge Base Home
    public function index(Request $request)
    {
        // Start the query
        $query = Article::where('is_published', true)->with('category');

        // Search Logic (if user typed something)
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('content', 'like', '%' . $request->search . '%');
        }

        $articles = $query->latest()->paginate(9); // Show 9 per page

        return view('kb.index', compact('articles'));
    }

    // 2. Show a Single Article
    public function show(Article $article)
    {
        // Security: Don't show drafts to public
        if (!$article->is_published) {
            abort(404);
        }

        return view('kb.show', compact('article'));
    }
}
