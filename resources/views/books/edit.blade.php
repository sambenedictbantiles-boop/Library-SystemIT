@extends('layouts.app')
@section('main-class', 'page-content--centered')
@section('content')
    <article class="form-card book-form-card">
        <h1>Edit book</h1>
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($book->cover)
                <img class="current-cover" src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
            @endif

            <div class="form-grid">
                <label class="full-width">New cover photo (leave empty to keep the current cover)
                    <input type="file" name="cover" accept="image/*">
                    @error('cover')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>Title
                    <input type="text" name="title" value="{{ old('title', $book->title) }}"
                        @error('title') aria-invalid="true" @enderror>
                    @error('title')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>Author
                    <input type="text" name="author" value="{{ old('author', $book->author) }}"
                        @error('author') aria-invalid="true" @enderror>
                    @error('author')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>Year
                    <input type="number" name="year" value="{{ old('year', $book->year) }}"
                        @error('year') aria-invalid="true" @enderror>
                    @error('year')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>Category
                    <select name="category_id">
                        <option value="">-- Choose a category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>ISBN (optional)
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                        @error('isbn') aria-invalid="true" @enderror>
                    @error('isbn')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
                <label>Copies
                    <input type="number" name="copies" min="0" step="1" value="{{ old('copies', $book->copies) }}"
                        @error('copies') aria-invalid="true" @enderror>
                    @error('copies')
                        <small>{{ $message }}</small>
                    @enderror
                </label>
            </div>

            <div class="form-actions">
                <button type="submit">Update</button>
                <a href="{{ route('books.index') }}" role="button" class="button-link outline">Cancel</a>
            </div>
        </form>
    </article>
@endsection
