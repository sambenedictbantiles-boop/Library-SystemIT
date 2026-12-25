@extends('layouts.app')
@section('title', 'Books')
@section('content')
    <div class="page-heading">
        <h1>Books</h1>
        @auth
            <a href="{{ route('books.create') }}" role="button" class="button-link">Add book</a>
        @endauth
    </div>
    <form method="GET" action="{{ route('books.index') }}" class="search-row">
        <input type="search" name="search" value="{{ request('search') }}"
            placeholder="Search title or author" aria-label="Search title or author">
        <select name="category_id" aria-label="Filter by category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Search</button>
    </form>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Copies</th>
                    @auth
                        <th>Actions</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            @if ($book->cover)
                                <img class="book-cover" src="{{ asset('storage/' . $book->cover) }}"
                                    alt="{{ $book->title }}">
                            @else
                                <div class="book-cover-placeholder" aria-label="No cover">No cover</div>
                            @endif
                        </td>

                        <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category?->name ?? '—' }}</td>
                        <td>{{ $book->year }}</td>
                        <td>{{ $book->copies }}</td>
                        @auth
                            <td>
                                <a href="{{ route('books.edit', $book) }}">Edit</a>
                                @if (auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('books.destroy', $book) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="outline">Delete</button>
                                    </form>
                                @endif
                            </td>
                        @endauth
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->check() ? 7 : 6 }}">No books found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p>Showing {{ $books->firstItem() ?? 0 }} to {{ $books->lastItem() ?? 0 }} of {{ $books->total() }} books</p>
    @if ($books->hasPages())
        <nav class="book-pagination" aria-label="Book pages">
            @if ($books->onFirstPage())
                <span aria-disabled="true">Previous</span>
            @else
                <a href="{{ $books->previousPageUrl() }}" rel="prev">Previous</a>
            @endif

            @foreach ($books->getUrlRange(1, $books->lastPage()) as $page => $url)
                @if ($page == $books->currentPage())
                    <span aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($books->hasMorePages())
                <a href="{{ $books->nextPageUrl() }}" rel="next">Next</a>
            @else
                <span aria-disabled="true">Next</span>
            @endif
        </nav>
    @endif
@endsection
