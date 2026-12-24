<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Models\Article;
use Illuminate\Support\Facades\Gate;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index()
    {
        $latest_items = Article::latest()->paginate(10);

        return view('articles.index', ['articles' => $latest_items]);
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:256',
            'url' => 'required|string|url',
            'description' => 'nullable|max:1024',
            'image_url' => 'nullable|url',
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')], // 'or : 'exists:categories,id'
            'liked' => 'nullable|boolean',
            'priority' => ['nullable', Rule::enum(Priority::class)],

        ]);
        $validated['user_id'] = Auth::id(); // auth()->id()

        $article = Article::create($validated); // TODO: Setup hasMany relation for the User model and use that to create articles ...

        return redirect()->route('articles.index')->with([
            'success' => 'New article successfully added!',
            'new_article' => $article,
        ]);
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    public function edit(Article $atricle)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        if (!empty($request->input('user_id'))) {
            Gate::authorize('admin_guard');
        }

    }

    public function destroy(string $id)
    {
        //
    }
}
