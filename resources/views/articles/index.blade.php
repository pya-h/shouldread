@extends('layouts.app')

@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator<int, \App\Models\Article> $articles */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
@endphp

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="page-title h3 mb-1">Articles</h1>
            <p class="text-muted mb-0">Your reading list at a glance.</p>
        </div>
        <a href="{{ route('articles.create') }}" class="btn btn-gradient">
            <x-fas-plus class="me-1" style="width:.85rem;height:.85rem;" /> Add Article
        </a>
    </div>

    @if(isset($categories) && $categories->isNotEmpty())
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('articles.index') }}" class="pill {{ !request('category_id') ? 'active' : '' }}">All</a>
            @foreach ($categories as $category)
                <a href="{{ route('articles.index', ['category_id' => $category->id]) }}"
                    class="pill {{ (string) request('category_id') === (string) $category->id ? 'active' : '' }}">
                    {{ $category->title }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="app-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-center">
                        <th class="d-none d-md-table-cell">ID</th>
                        <th class="text-start">Title</th>
                        <th class="d-none d-lg-table-cell">Category</th>
                        <th>Priority</th>
                        <th>Liked</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        @php
                            $priorityValue = $article->priority?->value ?? 'low';
                            $priorityClass = match($priorityValue) {
                                'max' => 'danger',
                                'high' => 'warning',
                                'medium' => 'info',
                                default => 'secondary',
                            };
                        @endphp
                        <tr class="text-center">
                            <td class="d-none d-md-table-cell text-muted">{{ $article->id }}</td>
                            <td class="text-start">
                                <a href="{{ $article->url }}" target="_blank" rel="noopener"
                                    class="fw-semibold text-decoration-none text-dark">
                                    {{ $article->title }}
                                    <x-fas-arrow-up-right-from-square class="ms-1 text-muted"
                                        style="width:.7rem;height:.7rem;" />
                                </a>
                                @if($article->read)
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis ms-2">Read</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="badge rounded-pill text-bg-light border">{{ $categories?->firstWhere('id', $article->category_id)?->title ?? 'None' }}</span>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-bg-{{ $priorityClass }}">{{ ucfirst($priorityValue ?? 'low') }}</span>
                            </td>
                            <td>
                                @if($article->liked)
                                    <x-fas-thumbs-up class="text-success" style="width:1rem;height:1rem;" />
                                @else
                                    <x-fas-thumbs-down class="text-muted" style="width:1rem;height:1rem;" />
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-secondary"
                                        title="View / Edit">
                                        <x-fas-pen style="width:.85rem;height:.85rem;" />
                                    </a>
                                    <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Delete"
                                            onclick="return confirm('Delete this article?')">
                                            <x-fas-trash style="width:.85rem;height:.85rem;" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <x-fas-inbox class="mb-2 d-block mx-auto" style="width:2rem;height:2rem;" />
                                No articles yet — add your first one!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
@endsection
