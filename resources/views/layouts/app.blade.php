<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>Movie App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet"
     href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .movie-card {
            transition: 0.3s;
            border-radius: 12px;
            overflow: hidden;
        }

        .movie-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .poster {
            height: 300px;
            object-fit: cover;
        }

        .spinner {
            display: none;
        }

        .empty-state {
            margin-top: 80px;
            text-align: center;
            color: #888;
        }
    </style>
</head>
<body>

@if(session()->has('user'))
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="{{ route('movies') }}">🎬 MovieApp</a>

    <div class="ml-auto">
        <a href="{{ route('favorites') }}" class="btn btn-outline-light btn-sm">
            ⭐ Favorites
        </a>
        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm ml-2">
            Logout
        </a>
    </div>
</nav>
@endif

<div class="container py-4">
    @yield('content')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.11/jquery.lazy.min.js"></script>
@yield('scripts')

</body>
</html>
