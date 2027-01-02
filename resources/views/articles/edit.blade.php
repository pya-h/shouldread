@extends('layouts.app')

@php
    /** @var \App\Models\Article $article */
    /** @var \App\Enums\Priority[] $priorities */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
@endphp
@php $priorityValue = $article->priority?->value; @endphp

@section('content')
    <script>
        const switchEnableMode = (elementId, initialValue) => {
            const element = document.getElementById(elementId);
            if (!element.disabled && element.value != initialValue &&
                !confirm("This will clear your input; You sure?")) {
                return;
            }
            element.disabled = !element.disabled;
            if (!element.disabled) {
                element.focus();
            } else {
                element.value = initialValue;
            }
        };
    </script>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
                <x-fas-arrow-left style="width:.85rem;height:.85rem;" />
            </a>
            <div>
                <h1 class="page-title h3 mb-0">Article #{{ $article->id }}</h1>
                <p class="text-muted mb-0 small">Click the pencil to unlock a field for editing.</p>
            </div>
        </div>
        <a href="{{ $article->url }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
            <x-fas-arrow-up-right-from-square class="me-1" style="width:.75rem;height:.75rem;" /> Open Link
        </a>
    </div>

    <div class="app-card p-4">
        <form action="{{ route('articles.update', $article) }}" method="post">
            @csrf
            @method('PATCH')

            <div class="row g-3">
                <div class="col-12">
                    <label for="txtTitle" class="field-label">Title</label>
                    <div class="input-group mt-1">
                        <input class="form-control" id="txtTitle" name="title"
                            value="{{ old('title', $article->title) }}"
                            @if (old('title', $article->title) === $article->title) disabled @endif>
                        <button type="button" class="btn btn-outline-warning"
                            onclick="switchEnableMode('txtTitle', {{ Js::from($article->title) }});"
                            title="Edit title">
                            <x-fas-pen style="width:.85rem;height:.85rem;"></x-fas-pen>
                        </button>
                    </div>
                    @error('title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="txtUrl" class="field-label">URL</label>
                    <div class="input-group mt-1">
                        <input class="form-control" id="txtUrl" name="url" type="url"
                            value="{{ old('url', $article->url) }}"
                            @if (old('url', $article->url) === $article->url) disabled @endif>
                        <button type="button" class="btn btn-outline-warning"
                            onclick="switchEnableMode('txtUrl', {{ Js::from($article->url) }});"
                            title="Edit URL">
                            <x-fas-pen style="width:.85rem;height:.85rem;"></x-fas-pen>
                        </button>
                    </div>
                    @error('url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="txtImageUrl" class="field-label">Image URL</label>
                    <div class="input-group mt-1">
                        <input class="form-control" id="txtImageUrl" name="image_url" type="url"
                            value="{{ old('image_url', $article->image_url) }}"
                            @if (old('image_url', $article->image_url) === $article->image_url) disabled @endif>
                        <button type="button" class="btn btn-outline-warning"
                            onclick="switchEnableMode('txtImageUrl', {{ Js::from($article->image_url) }});"
                            title="Edit image URL">
                            <x-fas-pen style="width:.85rem;height:.85rem;"></x-fas-pen>
                        </button>
                    </div>
                    @error('image_url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="txtDescription" class="field-label">Description</label>
                    <textarea class="form-control mt-1" id="txtDescription" name="description" rows="4">{{ old('description', $article->description) }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="selectCategory" class="field-label">Category</label>
                    <div class="input-group mt-1">
                        <select class="form-select" id="selectCategory" name="category_id"
                            @if ((string) old('category_id', $article->category_id) === (string) $article->category_id) disabled @endif>
                            <option value="">No category</option>
                            @forelse ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    @selected((string) old('category_id', $article->category_id) === (string) $cat->id)>
                                    {{ $cat->title }}
                                </option>
                            @empty
                                <option value="-1" disabled>No categories yet...</option>
                            @endforelse
                        </select>
                        <button type="button" class="btn btn-outline-warning"
                            onclick="switchEnableMode('selectCategory', {{ Js::from($article->category_id) }});"
                            title="Edit category">
                            <x-fas-pen style="width:.85rem;height:.85rem;"></x-fas-pen>
                        </button>
                    </div>
                    @error('category_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="selectPriority" class="field-label">Priority</label>
                    <div class="input-group mt-1">
                        <select class="form-select" id="selectPriority" name="priority"
                            @if (old('priority', $priorityValue) === $priorityValue) disabled @endif>
                            @foreach ($priorities as $priority)
                                <option value="{{ $priority->value }}"
                                    @selected(old('priority', $priorityValue) === $priority->value)>
                                    {{ $priority->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-outline-warning"
                            onclick="switchEnableMode('selectPriority', {{ Js::from($priorityValue) }});"
                            title="Edit priority">
                            <x-fas-pen style="width:.85rem;height:.85rem;"></x-fas-pen>
                        </button>
                    </div>
                    @error('priority')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-gradient px-4">
                    <x-fas-floppy-disk class="me-1" style="width:.85rem;height:.85rem;" /> Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection
