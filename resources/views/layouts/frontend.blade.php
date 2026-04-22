<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Cybersecurity & Innovations Club - SLAU' }}</title>
    <meta name="description" content="Cybersecurity and Innovations Club at St. Lawrence University, Uganda - A student-led community for practical cybersecurity learning, responsible innovation, and visible campus participation.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>
<body class="page-shell">


    <main class="pt-24">
        @yield('content')
        {{ $slot }}
    </main>



    
</body>
</html>
