<?php

namespace App\Http\Controllers;

use App\Enums\Priority;
use App\Models\Article;
use App\Models\Category;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index()
    {
        $latest_items = Article::latest()->paginate(10);
        $categories = Category::orderBy('title')->get();

        return view('articles.index', ['articles' => $latest_items, 'categories' => $categories]);
    }

    public function create()
    {
        return view('articles.create', [
            'priorities' => Priority::cases(),
            'categories' => Category::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|min:3|max:256',
            'url' => 'required|string|url',
            'description' => 'nullable|max:1024|min:5',
            'image_url' => 'nullable|url',
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')], // 'or : 'exists:categories,id'
            'liked' => 'nullable|boolean',
            'priority' => ['nullable', Rule::enum(Priority::class)],

        ]);
        $validated['user_id'] = Auth::id(); // auth()->id()

        if ($validated['user_id'] === null) {
            $validated['user_id'] = 1; // admin // TODO: Remove this if clause; this is just temp until i wire the user and authentication to the app.
        }
        $article = Article::create($validated); // TODO: Setup hasMany relation for the User model and use that to create articles ...

        return redirect()->route('articles.index')->with([
            'success' => 'New article successfully added!',
            'new_article' => $article,
        ]);
    }

    public function show(Article $article)
    {
        // TODO: Design a dedicated show view later, with section to load the whole article too.
        return $this->edit($article);
    }

    public function edit(Article $article)
    {
        $priorities = Priority::cases();
        $categories = Category::orderBy('title')->get();
        return view('articles.edit', compact('article', 'priorities', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        if (! empty($request->input('user_id'))) {
            Gate::authorize('admin_guard');
        }
        $validated = $request->validate([
            'title' => 'sometimes|required|string|min:3|max:256',
            'url' => 'sometimes|required|url',
            'description' => 'sometimes|nullable|max:1024|min:5',
            'image_url' => 'sometimes|nullable|url',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'liked' => 'sometimes|boolean',
            'priority' => ['sometimes', Rule::enum(Priority::class)],
            'read' => 'sometimes|boolean',
        ]);
        $article->update($validated);

        return redirect()->route('articles.show', $article)->with(['success' => "Article#$article->id updated."]);
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('articles.index')->with(['success' => 'Article successfully deleted.', 'deleted' => $article]);
    }
}
