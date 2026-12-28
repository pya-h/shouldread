@extends('layouts.app')

@section('content')
    <div class="row mx-1">

        <a href="{{ route('articles.create') }}" class="col-lg-1 btn btn-primary my-3">Add Article</a>
        <div class="col-lg-2"></div>
        <div class="col">
            @foreach ($categories as $category)
                <a href="#" class="btn btn-outline-dark my-3">{{ $category->title }}</a>
            @endforeach
        </div>
    </div>
        
    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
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
                <tr class="text-center">
                    <td>{{ $article->id }}</td>
                    <td><a href="{{ $article->url }}" style="text-decoration: none;">{{ $article->title }}</a></td>
                    <td>{{ $categories->firstWhere('id', $article->category_id)?->title ?? 'None' }}</td>
                    <td>{{ $article->priority }}</td>
                    <td>
                        @if($article->liked)
                            <x-fas-thumbs-up class="mx-auto w-100" style="width: 1rem; height: 1rem;" />
                        @else
                            <x-fas-not-equal class="mx-auto w-100" style="width: 1rem; height: 1rem;" />
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-secondary btn-sm">
                            <x-fas-circle-info style="color:lightgray; width: 1rem; height: 1rem;" />
                        </a>
                        <form action="{{ route('articles.destroy', $article) }}}}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                <x-fas-circle-xmark style="width: 1rem; height: 1rem;" />
                            </button>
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