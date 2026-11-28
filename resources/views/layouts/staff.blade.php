<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Staff') — KantinGO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F4F0] text-[#252920] antialiased">

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="sticky top-0 h-screen w-60 shrink-0 overflow-y-auto border-r border-[#EAE7DF] bg-white px-4 py-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-2">
            <span class="grid size-9 place-items-center rounded-[12px] bg-[#E34B1B] text-white">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </span>
            <span class="text-lg font-black tracking-tight">Kantin<span class="text-[#E34B1B]">GO</span></span>
        </a>

        <nav class="mt-8 space-y-1 text-sm font-semibold">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('admin.*') ? 'bg-[#242A21] text-white' : 'text-[#72756b] hover:bg-[#F5F4F0] hover:text-[#242A21]' }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
            @endif
            <a href="{{ route('staff.orders.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('staff.orders*') ? 'bg-[#242A21] text-white' : 'text-[#72756b] hover:bg-[#F5F4F0] hover:text-[#242A21]' }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Pesanan
                @php $pendingCount = \App\Models\Order::whereNotIn('status',['completed','rejected'])->count() @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto grid size-5 place-items-center rounded-full bg-[#E34B1B] text-[10px] font-bold text-white">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('staff.menu.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('staff.menu*') ? 'bg-[#242A21] text-white' : 'text-[#72756b] hover:bg-[#F5F4F0] hover:text-[#242A21]' }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Kelola Menu
            </a>
            <a href="{{ route('staff.settings.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('staff.settings*') ? 'bg-[#242A21] text-white' : 'text-[#72756b] hover:bg-[#F5F4F0] hover:text-[#242A21]' }}">
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Pengaturan
            </a>
        </nav>

        <div class="mt-auto pt-10">
            <div class="flex items-center gap-3 rounded-xl border border-[#EAE7DF] p-3">
                <span class="grid size-9 place-items-center rounded-full bg-[#EEF1E7] text-sm font-black text-[#397A4B] uppercase">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-xs font-bold">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-[#85877D] capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-[#EAE7DF] py-2 text-xs font-semibold text-[#85877D] transition hover:border-[#E34B1B]/40 hover:text-[#E34B1B]">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main content --}}
    <main class="flex-1 overflow-auto px-6 py-8">
        @yield('content')
    </main>
</div>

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
