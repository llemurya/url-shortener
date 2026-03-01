<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'URL Shortener')</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<nav>
    <a href="{{ route('shortlinks.create') }}">Home</a>
    <a href="{{ route('dashboard') }}">Dashboard</a>
</nav>

@yield('content')

</body>
</html>
