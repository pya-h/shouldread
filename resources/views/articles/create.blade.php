@extends('layouts.app')
@section('content')

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf
        <div>
            <div class="mb-3">

                <label>Title</label>
                <input class="form-control" type="text" name="title" value="{{ old('title') }}">
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">

                <label>URL</label>
                <input type="url" class="form-control" name="url" value="{{ old('url') }}">
                @error('url')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">

                <label>Description</label>
                <textarea class="form-control" name="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mv-3">

                <label>Priority</label>
                <select name="priority" class="form-control">
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority->value }}" @selected(old('priority') === $priority->value)>
                            {{ $priority->name }}
                        </option>
                    @endforeach
                </select>
                @error('priority')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">

                <label>Category</label>
                <select name="category_id" class="form-control">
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
        </div>
        <button type="submit" class="btn btn-success">Add</button>
        <a href="{{ route('articles.index')}}" class="btn btn-warning mx-1">Cancel</a> {{-- TODO: Better to route to
        previouse
        page instead of index everytime --}}
    </form>
@endsection
