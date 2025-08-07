<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="http://localhost:5426/storage/favicons/hcgUyCOzt8ZVg0ReZnhkik3TKPmwijyW2ObocBzo.png"
        type="image/png">
    <link rel="shortcut icon" href="http://localhost:5426/storage/favicons/hcgUyCOzt8ZVg0ReZnhkik3TKPmwijyW2ObocBzo.png"
        type="image/png">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light font-josefin antialiased">
    <!-- Content -->
    {{ $slot }}
</body>

</html>
