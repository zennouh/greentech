@props(["title"])
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>

    {{--
    <link rel="stylesheet" href="{{ asset(" css/app.css") }}"> --}}
    <title>{{ $title }}</title>
</head>

<body class="font-outfit antialiased bg-gray-50 text-gray-900">
    @include("components.header")
    <main>
        {{ $slot }}
    </main>
    @include("components.footer")
</body>

</html>