<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>vinandra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<body class="">
    <header>
        <nav>
            <h1>vinandra blog</h1>
            <a href="/vinandra">blogs</a>
            <a href="/vinandra/create">ini adalah create</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>

</html>
