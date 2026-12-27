@extends('layouts.app')
@section('content')

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf
        <div class="container">
            <div class="row mb-3">

                <label class="col-3 col-md-2 col-lg-1 my-auto">Title</label>
                <input class="col form-control" type="text" name="title" value="{{ old('title') }}">
                @error('title')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">

                <label class="col-3 col-md-2 col-lg-1 my-auto">URL</label>
                <input type="url" class="col form-control" name="url" value="{{ old('url') }}">
                @error('url')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">

                <label class="col-3 col-md-2 col-lg-1 my-auto">Description</label>
                <textarea class="col form-control" name="description">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-3">

                <label class="col-3 col-md-2 col-lg-1 my-auto">Priority</label>
                <select name="priority" class="col form-control">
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

            <div class="row mb-3">

                <label class="col-3 col-md-2 col-lg-1 my-auto">Category</label>
                <select name="category_id" class="col form-control">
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
            <div class="row mt-3">
                <div class="col-lg-8 col-md-6 col-0"></div>
                <a href="{{ route('articles.index')}}" class="col btn btn-warning mx-1">Cancel</a> 
                {{-- TODO: Better to route to previous page instead of index everytime --}}
                <button type="submit" class="col btn btn-success">Add</button>
            </div>
        </div>
    </form>
@endsection
