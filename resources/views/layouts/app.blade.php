<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Komek By Ticket' }}</title>

    {{-- 
        Подкл. локал. CSS и JS через Laravel Vite.
        Laravel обработает resources/css/app.css и resources/js/app.js.
    --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page">
        @yield('content')
    </div>
</body>
</html>