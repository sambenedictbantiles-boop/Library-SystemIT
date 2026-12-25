@extends('layouts.app')
@section('title', $book->title)
@section('main-class', 'page-content--centered')
@section('content')
    <article class="book-card">
        <a href="{{ route('books.index') }}">Back to books</a>
        <div class="book-details">
            @if ($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
            @else
                <div class="book-cover-placeholder large" aria-label="No cover">No cover</div>
            @endif
            <div class="book-details-content">
                <h1>{{ $book->title }}</h1>
                <dl>
                    <div><dt>Author</dt><dd>{{ $book->author }}</dd></div>
                    <div><dt>Year</dt><dd>{{ $book->year ?? '—' }}</dd></div>
                    <div><dt>Category</dt><dd>{{ $book->category?->name ?? '—' }}</dd></div>
                    <div><dt>ISBN</dt><dd>{{ $book->isbn ?? 'Not set' }}</dd></div>
                    <div><dt>Copies</dt><dd>{{ $book->copies }}</dd></div>
                </dl>
                @auth
                    <div class="book-actions">
                        <a href="{{ route('books.edit', $book) }}" role="button" class="button-link">Edit</a>
                        @if (auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('books.destroy', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="outline">Delete (admin only)</button>
                            </form>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </article>
@endsection
