<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Certificate - {{ config('app.name') }}</title>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/html5-qrcode" defer></script>
    <script>
        function applyTheme() {
            const userPref = localStorage.getItem('darkMode');
            const systemPref = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (userPref === 'true' || (userPref === null && systemPref)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
        applyTheme();
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 antialiased">
    <div class="min-h-screen flex flex-col">
        <main class="flex-1 flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>