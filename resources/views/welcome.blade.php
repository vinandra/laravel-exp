<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vinandra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-center px-8 py-12">
    <h1 class="text-blue-400">selamat datang di web saya vinandra</h1>
    <p>Klik tombol di bawah untuk melihat list</p>
    <a href="/vinandra" class="btn mt-4 inline-block">
        vinandra
    </a>
</body>

</html>
