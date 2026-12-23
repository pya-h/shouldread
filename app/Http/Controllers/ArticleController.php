<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Models\Article;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $latest_items = Article::latest()->paginate(10);

        return view('articles.index', ['articles' => $latest_items]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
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

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact($article));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
