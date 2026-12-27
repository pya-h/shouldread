@extends('layouts.app')

@section('content')
    <a href="{{ route('articles.create') }}" class="btn btn-primary mv-3">Add Article</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Liked?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td href="{{ $article->url }}">{{ $article->title }}</td>
                    <td>{{ $categories->firstWhere('id', $article->category_id)?->title ?? 'None' }}</td>
                    <td>{{ $article->priority }}</td>
                    <td>@if($article->liked) &#x2713; @else &#2717; @endif</td>
                    <td>
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-info btn-sm">
                            &#9432;
                        </a>
                        <form action="{{ route('articles.destroy', $article) }}}}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">&#2716;</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nothing yet...</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $articles->links() }}
@endsection
