@extends('layouts.app')
@section('content')

    <form action="{{ route('articles.create') }}" method="POST">
        @csrf
        <div>
            <label>Title</label>
            <input class="form-control" type="text" name="title" value="{{ old('title') }}">
            @error('title')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <label>URL</label>
            <input type="url" class="form-control" name="url" value="{{ old('url') }}">
            @error('url')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <label>Description</label>
            <textarea class="form-control" name="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <select name="priority">
                @foreach ($priorities as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority') === $priority->value)>
                        {{ $priority->name }}
                    </option>
                @endforeach
            </select>
            @error('priority')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <select name="category_id">
                @forelse ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') === $category->id)>
                        {{ $category->title }}
                    </option>
                @empty
                    <option value="-1">No categories yet...</option>
                    {{-- TODO: Add fast-category creation --}}
                @endforelse
            </select>
        </div>
    </form>
@endsection
