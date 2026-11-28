@extends('layouts.app')

@section('title', 'Menu Hari Ini — KantinGO')

@section('content')
<div class="min-h-screen bg-[#FAF9F5] text-[#252920]">

    {{-- Header --}}
    <header class="sticky top-0 z-30 border-b border-[#EAE7DF] bg-[#FAF9F5]/95 backdrop-blur">
        <nav class="mx-auto flex h-[72px] max-w-[1360px] items-center justify-between gap-4 px-4 sm:px-7">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="grid size-10 place-items-center rounded-[14px] bg-[#E34B1B] text-white">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </span>
                <span class="text-xl font-black tracking-tight">
                    Kantin<span class="text-[#E34B1B]">GO</span>
                    <small class="ml-2 hidden text-[10px] font-semibold tracking-wide text-[#85877D] sm:inline">SMKN 1 ADIWERNA</small>
                </span>
            </a>

            <div class="hidden items-center gap-8 text-[13px] font-semibold text-[#72756b] md:flex">
                <a href="#menu" class="text-[#242A21] hover:text-[#E34B1B]">Menu Hari Ini</a>
                <a href="#cara-pesan" class="hover:text-[#E34B1B]">Cara Pesan</a>
                @auth
                    <a href="{{ route('orders.index') }}" class="hover:text-[#E34B1B]">Pesanan Saya</a>
                @endauth
                <a href="mailto:kantin@smkn1adiwerna.sch.id" class="hover:text-[#E34B1B]">Chat Petugas</a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('cart.show') }}" class="relative grid size-10 place-items-center rounded-xl border border-[#EAE7DF] bg-white transition hover:border-[#E34B1B]/40" aria-label="Keranjang">
                        <svg class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 grid size-5 place-items-center rounded-full bg-[#E34B1B] text-[10px] font-bold text-white">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div class="hidden items-center gap-2 border-l border-[#EAE7DF] pl-3 sm:flex">
                        <span class="grid size-9 place-items-center rounded-full bg-[#EEF1E7] text-sm font-bold text-[#397A4B] uppercase">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                        <span class="max-w-32 truncate text-xs font-semibold">
                            {{ auth()->user()->name }}
                            <small class="block text-[10px] font-normal text-[#85877D]">Profil siswa</small>
                        </span>
                    </div>
                    @if(auth()->user()->isStaff() || auth()->user()->isAdmin())
                        <a href="{{ route('staff.orders.index') }}" class="hidden rounded-xl bg-[#242A21] px-4 py-2 text-xs font-bold text-white sm:block hover:bg-[#E34B1B]">Staff Panel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="sm:hidden">
                        @csrf
                        <button type="submit" class="rounded-xl border border-[#EAE7DF] px-3 py-2 text-xs font-semibold text-[#85877D]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-[#EAE7DF] bg-white px-4 py-2 text-xs font-bold text-[#242A21] transition hover:border-[#E34B1B]/40">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#E34B1B] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#C93D14]">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-[1360px] px-4 pt-7 pb-16 sm:px-7">

        {{-- Hero --}}
        <section class="relative isolate overflow-hidden rounded-[26px] bg-[#242A21] text-white shadow-[0_14px_50px_rgba(36,42,33,.12)]">
            <div class="absolute -top-28 -right-16 -z-10 size-[440px] rounded-full bg-[#E34B1B]/20 blur-3xl"></div>
            <div class="grid min-h-[320px] items-center md:grid-cols-[1.1fr_.9fr]">
                <div class="px-7 py-10 sm:px-12 sm:py-12">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[10px] font-bold tracking-[.15em] text-[#f6d5c9]">
                        ✦ ISTIRAHAT MAKIN NIKMAT
                    </span>
                    <h1 class="mt-5 max-w-[570px] text-[36px] leading-[1.08] font-black tracking-[-.04em] sm:text-[50px]">
                        Perut kenyang,<br />
                        belajar jadi <span class="text-[#F28B63]">tenang.</span>
                    </h1>
                    <p class="mt-4 max-w-[470px] text-sm leading-6 text-white/65 sm:text-[15px]">
                        Menu favorit kantin sekolah, tinggal klik dan ambil. Lebih praktis, nggak perlu buru-buru antre.
                    </p>
                    <a href="#menu" class="mt-7 inline-flex h-12 items-center gap-3 rounded-xl bg-[#E34B1B] px-5 text-sm font-bold text-white shadow-lg shadow-black/15 transition hover:-translate-y-0.5 hover:bg-[#C93D14]">
                        Yuk, pilih menu →
                    </a>
                    <p class="mt-5 flex items-center gap-2 text-xs text-white/55">
                        <svg class="size-4 text-[#F28B63]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-4 0v2M12 12v4"/></svg>
                        Jajanan enak dengan harga ramah kantong
                    </p>
                </div>
                <div class="relative hidden h-full min-h-[320px] items-center justify-center md:flex">
                    <div class="absolute top-[13%] right-[12%] size-[250px] rounded-full border border-white/10"></div>
                    <div class="absolute top-[20%] right-[17%] size-[210px] rounded-full bg-[#F6EEDC]"></div>
                    <div class="relative z-10 mr-10 -rotate-[5deg] text-[170px] drop-shadow-2xl">🍱</div>
                    <div class="absolute right-9 bottom-9 rounded-2xl border border-white/10 bg-white/10 p-3 backdrop-blur">
                        <p class="text-[10px] font-bold tracking-wide text-white/60">PILIHAN HARI INI</p>
                        <p class="mt-1 text-sm font-bold">Menu segar, siap dinikmati</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Status Bar --}}
        <section class="mt-5 grid gap-3 rounded-2xl border border-[#EAE7DF] bg-white p-4 sm:grid-cols-3 sm:items-center sm:px-6">
            <div class="flex items-center gap-3">
                <span class="grid size-10 place-items-center rounded-xl {{ $settings->is_open ? 'bg-[#EEF1E7] text-[#397A4B]' : 'bg-[#fbe9e6] text-[#D83D32]' }}">
                    <span class="size-2.5 rounded-full {{ $settings->is_open ? 'bg-[#397A4B]' : 'bg-[#D83D32]' }}"></span>
                </span>
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-[#85877D]">STATUS KANTIN</p>
                    <p class="mt-0.5 text-sm font-bold {{ $settings->is_open ? 'text-[#397A4B]' : 'text-[#D83D32]' }}">
                        {{ $settings->is_open ? 'Buka — siap menerima pesanan' : 'Tutup sementara' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 sm:justify-center">
                <svg class="size-5 text-[#E34B1B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-[#85877D]">JAM OPERASIONAL</p>
                    <p class="mt-0.5 text-sm font-semibold">Setiap hari sekolah · {{ $settings->opening_time }}–{{ $settings->closing_time }} WIB</p>
                </div>
            </div>
            <div class="flex items-center gap-3 sm:justify-end">
                <svg class="size-5 text-[#E34B1B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-[#85877D]">PEMESANAN</p>
                    <p class="mt-0.5 text-sm font-semibold">Ambil sendiri atau antar ke kelas</p>
                </div>
            </div>
        </section>

        {{-- Active Order Banner --}}
        @if($activeOrder)
        <section class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#F0D1C4] bg-[#FFF5F0] p-4 sm:px-6">
            <div>
                <p class="text-[10px] font-extrabold tracking-[.14em] text-[#E34B1B]">PESANAN SEDANG DIPROSES</p>
                <p class="mt-1 text-sm font-black">{{ $activeOrder->order_number }} · {{ $activeOrder->statusLabel() }}</p>
                <p class="mt-1 text-xs text-[#85877D]">
                    {{ $activeOrder->fulfillment_method === 'delivery' ? "Diantar ke {$activeOrder->location_block} · {$activeOrder->location_room}" : 'Ambil sendiri di kantin' }}
                </p>
            </div>
            <a href="{{ route('orders.index') }}" class="rounded-xl bg-[#E34B1B] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#C93D14]">
                Lihat progres pesanan
            </a>
        </section>
        @endif

        {{-- Menu Section --}}
        <section id="menu" class="mt-10 scroll-mt-24">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-[10px] font-extrabold tracking-[.18em] text-[#E34B1B]">DIBUAT DENGAN HANGAT</p>
                    <h2 class="mt-1 text-[27px] font-black tracking-[-.035em]">Menu kantin hari ini</h2>
                    <p class="mt-1 text-sm text-[#85877D]">Pilih yang kamu suka, kami siapkan untukmu.</p>
                </div>
                <form method="GET" action="{{ route('home') }}" class="flex gap-2">
                    <input type="hidden" name="category" value="{{ request('category') }}" />
                    <label class="relative block w-full md:max-w-[330px]">
                        <svg class="absolute top-3.5 left-4 size-4 text-[#85877D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        <input name="search" value="{{ request('search') }}" placeholder="Cari makanan atau minuman"
                            class="h-12 w-full rounded-xl border border-[#EAE7DF] bg-white pr-4 pl-11 text-sm transition outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
                    </label>
                </form>
            </div>

            {{-- Category Filter --}}
            <div class="mt-5 flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('home', array_merge(request()->except('category'), ['search' => request('search')])) }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition {{ !request('category') ? 'bg-[#242A21] text-white' : 'border border-[#EAE7DF] bg-white text-[#686b62] hover:border-[#E34B1B]/40' }}">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                    Semua menu
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('home', array_merge(request()->except('category'), ['category' => $cat->id, 'search' => request('search')])) }}"
                       class="inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-bold transition {{ request('category') == $cat->id ? 'bg-[#242A21] text-white' : 'border border-[#EAE7DF] bg-white text-[#686b62] hover:border-[#E34B1B]/40' }}">
                        @if(str_contains($cat->slug, 'minum'))
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                        @else
                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 2l2 20h14l2-20"/><path d="M3 2h18"/></svg>
                        @endif
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            {{-- Product Grid --}}
            @if($products->isEmpty())
                <div class="mt-5 rounded-2xl border border-dashed border-[#D8D5CC] bg-white px-5 py-16 text-center">
                    <svg class="mx-auto size-7 text-[#b8b5aa]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 2l2 20h14l2-20"/></svg>
                    <p class="mt-3 font-bold">Menu tidak ditemukan</p>
                    <p class="mt-1 text-sm text-[#85877D]">Coba kata kunci atau kategori lainnya.</p>
                </div>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($products as $product)
                    <article class="group overflow-hidden rounded-2xl border border-[#EAE7DF] bg-white transition duration-200 hover:-translate-y-1 hover:border-[#E34B1B]/25 hover:shadow-[0_15px_35px_rgba(36,42,33,.08)]">
                        <div class="relative aspect-[1.45] overflow-hidden bg-[#F6EEDC]">
                            @if($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="size-full object-cover transition duration-500 group-hover:scale-[1.04]" />
                            @else
                                <div class="grid size-full place-items-center text-6xl">🥗</div>
                            @endif
                            <span class="absolute top-3 left-3 rounded-lg bg-white/90 px-2.5 py-1 text-[10px] font-bold text-[#397A4B] backdrop-blur">
                                {{ $product->sold_count > 0 ? 'Favorit siswa' : $product->category->name }}
                            </span>
                        </div>
                        <div class="p-4">
                            <div class="flex min-h-[58px] justify-between gap-2">
                                <div>
                                    <h3 class="leading-5 font-bold">{{ $product->name }}</h3>
                                    <p class="mt-1 line-clamp-1 text-xs text-[#85877D]">{{ $product->description ?: $product->category->name }}</p>
                                </div>
                                <span class="shrink-0 self-start rounded-md bg-[#EEF1E7] px-2 py-1 text-[10px] font-semibold text-[#397A4B]">Kantin</span>
                            </div>
                            <div class="mt-4 flex items-center justify-between border-t border-[#F0EEE8] pt-3">
                                <div>
                                    <p class="text-[15px] font-black text-[#E34B1B]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <p class="mt-0.5 text-[10px] font-medium {{ $product->stock > 0 ? 'text-[#85877D]' : 'text-[#D83D32]' }}">
                                        {{ $product->stock > 0 ? "Stok {$product->stock}" : 'Habis' }}
                                    </p>
                                </div>
                                @auth
                                    <form method="POST" action="{{ route('cart.store') }}" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}" />
                                        <button type="submit"
                                            {{ ($product->stock <= 0 || !$settings->is_open) ? 'disabled' : '' }}
                                            class="grid size-9 place-items-center rounded-xl bg-[#242A21] text-white transition hover:bg-[#E34B1B] disabled:cursor-not-allowed disabled:bg-[#d2d2cc]">
                                            <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="grid size-9 place-items-center rounded-xl bg-[#242A21] text-white transition hover:bg-[#E34B1B]">
                                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Cara Pesan --}}
        <section id="cara-pesan" class="mt-14 rounded-[24px] bg-[#F6EEDC] px-6 py-9 sm:px-9">
            <div class="text-center">
                <p class="text-[10px] font-extrabold tracking-[.18em] text-[#E34B1B]">PRAKTIS BANGET</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight">Jajan jadi gampang.</h2>
                <p class="mt-2 text-sm text-[#85877D]">Tiga langkah sederhana, lalu makanan favoritmu siap.</p>
            </div>
            <div class="mt-7 grid gap-5 md:grid-cols-3">
                @foreach([
                    ['01', 'Pilih menu favorit', 'Jelajahi pilihan makanan dan minuman kantin.'],
                    ['02', 'Atur pengambilan', 'Pilih lokasi kelas atau ambil langsung di kantin.'],
                    ['03', 'Bayar dan nikmati', 'Pantau status pesanan sampai siap dinikmati.'],
                ] as [$num, $title, $detail])
                <div class="flex gap-4 rounded-2xl bg-white p-5">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#E34B1B]/10 text-sm font-black text-[#E34B1B]">{{ $num }}</span>
                    <div>
                        <h3 class="text-sm font-bold">{{ $title }}</h3>
                        <p class="mt-1 text-xs leading-5 text-[#85877D]">{{ $detail }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- Footer --}}
        <footer class="mt-14 border-t border-[#EAE7DF] pt-10 pb-6">
            <div class="flex flex-col items-center justify-between gap-5 sm:flex-row">
                <div class="flex items-center gap-2.5">
                    <span class="grid size-9 place-items-center rounded-[11px] bg-[#E34B1B] text-white">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                    </span>
                    <div>
                        <p class="text-sm font-black">Kantin<span class="text-[#E34B1B]">GO</span></p>
                        <p class="text-[10px] text-[#85877D]">Smart School Canteen · SMKN 1 Adiwerna</p>
                    </div>
                </div>
                <p class="text-xs text-[#85877D]">© {{ date('Y') }} KantinGO. Dibuat dengan ❤️ untuk siswa.</p>
            </div>
        </footer>

    </main>

    {{-- Mobile bottom nav --}}
    @auth
    <div class="fixed bottom-0 inset-x-0 z-20 border-t border-[#EAE7DF] bg-white/95 backdrop-blur md:hidden">
        <nav class="mx-auto grid max-w-sm grid-cols-4 px-2 py-1">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 py-1 text-[10px] font-semibold {{ request()->routeIs('home') ? 'text-[#E34B1B]' : 'text-[#85877D]' }}">
                <svg class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Home
            </a>
            <a href="#menu" class="flex flex-col items-center gap-1 py-1 text-[10px] font-semibold text-[#85877D]">
                <svg class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 2l2 20h14l2-20"/></svg>
                Menu
            </a>
            <a href="{{ route('cart.show') }}" class="relative flex flex-col items-center gap-1 py-1 text-[10px] font-semibold {{ request()->routeIs('cart*') ? 'text-[#E34B1B]' : 'text-[#85877D]' }}">
                <svg class="size-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                @if($cartCount > 0)
                    <span class="absolute top-0 left-1/2 ml-1 grid size-4 place-items-center rounded-full bg-[#E34B1B] text-[9px] font-bold text-white">{{ $cartCount }}</span>
                @endif
                Keranjang
            </a>
            <a href="{{ route('orders.index') }}" class="flex flex-col items-center gap-1 py-1 text-[10px] font-semibold {{ request()->routeIs('orders*') ? 'text-[#E34B1B]' : 'text-[#85877D]' }}">
                <span class="grid size-[18px] place-items-center rounded-full bg-[#EEF1E7] text-[10px] font-black text-[#397A4B] uppercase">{{ substr(auth()->user()->name, 0, 1) }}</span>
                Profil
            </a>
        </nav>
    </div>
    @endauth
</div>

<script>
// AJAX add to cart
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const btn = form.querySelector('button[type=submit]');
        btn.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(new FormData(form)),
            });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message);
            showToast(json.message, 'success');
            // Update cart badge
            document.querySelectorAll('.cart-badge').forEach(el => el.textContent = json.cart_count);
            const badgeEls = document.querySelectorAll('[data-cart-count]');
            badgeEls.forEach(el => { el.textContent = json.cart_count; el.classList.remove('hidden'); });
        } catch (err) {
            showToast(err.message || 'Gagal menambahkan ke keranjang.', 'error');
        } finally {
            btn.disabled = false;
        }
    });
});

function showToast(msg, type) {
    const toast = document.createElement('div');
    const bg = type === 'success' ? 'bg-[#242A21]' : 'bg-[#D83D32]';
    toast.className = `fixed bottom-20 right-4 z-50 flex items-center gap-3 rounded-2xl ${bg} px-5 py-4 text-sm font-semibold text-white shadow-xl max-w-sm md:bottom-6 transition-all`;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>
@endsection
