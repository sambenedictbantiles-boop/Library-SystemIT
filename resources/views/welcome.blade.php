@extends('layouts.app')
@section('title', 'Welcome')
@section('main-class', 'page-content--centered')
@section('content')
    <article class="welcome-card">
        <h1>Welcome to the Library</h1>
        <p>Browse the catalog, or sign in to manage books.</p>
        <a href="{{ route('books.index') }}" role="button" class="button-link">Browse books</a>
        @guest
            <div class="welcome-signin"><a href="{{ route('login') }}">Sign in</a></div>
        @endguest
    </article>
@endsection
