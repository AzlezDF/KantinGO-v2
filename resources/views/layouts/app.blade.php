<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'KantinGO') — Smart School Canteen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF9F5] text-[#252920] antialiased">

@yield('content')

{{-- Toast notifications --}}
@if(session('success'))
    <div id="toast-success" class="fixed bottom-6 right-4 z-50 flex items-center gap-3 rounded-2xl bg-[#242A21] px-5 py-4 text-sm font-semibold text-white shadow-xl max-w-sm">
        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#397A4B] text-xs">✓</span>
        {{ session('success') }}
    </div>
    <script>setTimeout(()=>document.getElementById('toast-success')?.remove(),3500)</script>
@endif
@if(session('error'))
    <div id="toast-error" class="fixed bottom-6 right-4 z-50 flex items-center gap-3 rounded-2xl bg-[#D83D32] px-5 py-4 text-sm font-semibold text-white shadow-xl max-w-sm">
        <span class="grid size-6 shrink-0 place-items-center rounded-full bg-white/20 text-xs">✕</span>
        {{ session('error') }}
    </div>
    <script>setTimeout(()=>document.getElementById('toast-error')?.remove(),4000)</script>
@endif

</body>
</html>
