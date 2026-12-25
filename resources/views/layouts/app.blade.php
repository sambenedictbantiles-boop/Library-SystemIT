<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library System')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>

<body>
    <header class="site-header">
        <nav>
            <ul>
                <li><strong>Library System</strong></li>
                <li><a href="{{ route('books.index') }}">Books</a></li>
            </ul>
            <ul>
                @auth
                    <li class="user-name"><span>{{ auth()->user()->name }}</span></li>
                    <li><span class="role-badge">{{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</span></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="button-link outline">Sign out</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Sign in</a></li>
                    <li><a href="{{ route('register') }}" role="button" class="button-link outline">Register</a></li>
                @endauth
            </ul>
        </nav>
    </header>
    <main class="page-content @yield('main-class')">
        @if (session('success') || $errors->any())
            <div class="page-alerts">
            @if (session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if ($errors->any())
                <x-alert type="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif
            </div>
        @endif
        <div class="page-body">
            @yield('content')
        </div>
    </main>

</body>

</html>
