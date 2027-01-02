@extends('layouts.app')

@php
    /** @var \App\Enums\Priority[] $priorities */
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Category> $categories */
@endphp

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
            <x-fas-arrow-left style="width:.85rem;height:.85rem;" />
        </a>
        <div>
            <h1 class="page-title h3 mb-0">New Article</h1>
            <p class="text-muted mb-0 small">Add a link to your reading list.</p>
        </div>
    </div>

    <div class="app-card p-4">
        <form action="{{ route('articles.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-12">
                    <label for="title" class="field-label">Title</label>
                    <input id="title" class="form-control mt-1" type="text" name="title"
                        value="{{ old('title') }}" placeholder="e.g. Designing Data-Intensive Applications">
                    @error('title')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="url" class="field-label">URL</label>
                    <input id="url" type="url" class="form-control mt-1" name="url"
                        value="{{ old('url') }}" placeholder="https://...">
                    @error('url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="image_url" class="field-label">Image URL <span class="text-muted fw-normal">(optional)</span></label>
                    <input id="image_url" type="url" class="form-control mt-1" name="image_url"
                        value="{{ old('image_url') }}" placeholder="https://...">
                    @error('image_url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="field-label">Description</label>
                    <textarea id="description" class="form-control mt-1" name="description" rows="4"
                        placeholder="A short summary or note...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="priority" class="field-label">Priority</label>
                    <select id="priority" name="priority" class="form-select mt-1">
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected(old('priority', 'medium') === $priority->value)>
                                {{ $priority->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('priority')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label for="category_id" class="field-label">Category</label>
                    <select id="category_id" name="category_id" class="form-select mt-1">
                        <option value="">No category</option>
                        @forelse ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                {{ $category->title }}
                            </option>
                        @empty
                            <option value="-1" disabled>No categories yet...</option>
                        @endforelse
                    </select>
                    @error('category_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="liked"
                            name="liked" value="1" @checked(old('liked'))>
                        <label class="form-check-label" for="liked">
                            <x-fas-thumbs-up class="me-1 text-success" style="width:.85rem;height:.85rem;" />
                            Mark as liked
                        </label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-gradient px-4">
                    <x-fas-plus class="me-1" style="width:.85rem;height:.85rem;" /> Add Article
                </button>
            </div>
        </form>
    </div>
@endsection
