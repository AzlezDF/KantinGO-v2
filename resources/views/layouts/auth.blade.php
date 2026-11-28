<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'KantinGO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF9F5] text-[#252920] antialiased">
    <div class="flex min-h-screen items-center justify-center px-4 py-16">
        <div class="w-full max-w-sm">
            @yield('content')
        </div>
    </div>
</body>
</html>
