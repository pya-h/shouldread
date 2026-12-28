@extends('layouts.app')

@section('content')
    <script>
        const switchEnebleMode = elementId => {
            if({{  }})
            const element = document.getElementById(elementId);
            element.disabled = !element.disabled;
        }
    </script>
    <div class="container">
        <form action="{{ route('articles.update', $article) }}}}" method="post">
            @csrf
            @method('PATCH') {{-- check whether this must be put or patch --}}
            <div class="row mb-3">
                <label label="txtTitle" class="col-3 col-md-2 col-lg-1 my-auto">Title</label>
                <input class="col form-control" disabled="true" id="txtTitle" name="title"
                    value="{{ old('title', $article->title) }}">
                <div class="col-1">
                    <button type="button" class="btn btn-outline-warning btn-sm mt-1"
                        onclick="switchEnebleMode('txtTitle');">
                        <x-fas-edit style="width:1rem; height: 1rem;"></x-fas-edit>
                    </button>
                </div>
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="row mb-3">
                <label for="txtUrl" class="col-3 col-md-2 col-lg-1 my-auto">URL</label>
                <input class="col form-control" disabled="true" id="txtUrl" name="url"
                    value="{{ old('url', $article->url) }}">
                <div class="col-1">
                    <button type="button" class="btn btn-outline-warning btn-sm mt-1" onclick="switchEnebleMode('txtUrl');">
                        <x-fas-edit style="width:1rem; height: 1rem;"></x-fas-edit>
                    </button>
                </div>
                @error('url')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="row mb-3">
                <label for="selectCategory" class="col-lg-1 col-md-2 col-3 my-auto">Category</label>
                <select class="col form-control" id="selectCategory" name="category" disabled>
                    @forelse ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category', $article->category_id) === $cat->id)>
                            {{ $cat->title }}</option>
                    @empty
                            <option value="-1">No Categories available!</option>
                    @endforelse
                </select>
                <div class="col-1">
                    <button type="button" class="btn btn-outline-warning btn-sm mt-1" onclick="switchEnebleMode('selectCategory')">
                        <x-fas-edit style="width:1rem;height:1rem;`"></x-fas-edit>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection