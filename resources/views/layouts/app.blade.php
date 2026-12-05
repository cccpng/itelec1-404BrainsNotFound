<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CCS Equipment') | 404 Brains Not Found</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    @include('partials.header')
    @include('partials.nav')
    <main class="container">
        @yield('content')
    </main>
    @include('partials.footer')
</body>
</html>