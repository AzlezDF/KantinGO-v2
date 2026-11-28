@extends('layouts.app')

@section('title', 'Keranjang — KantinGO')

@section('content')
<div class="min-h-screen bg-[#FAF9F5]">
    {{-- Header --}}
    <header class="sticky top-0 z-30 border-b border-[#EAE7DF] bg-[#FAF9F5]/95 backdrop-blur">
        <nav class="mx-auto flex h-16 max-w-4xl items-center gap-4 px-4 sm:px-7">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-sm font-bold text-[#E34B1B]">
                ← Kembali ke menu
            </a>
            <span class="text-[#EAE7DF]">|</span>
            <span class="text-sm font-black">Keranjang</span>
        </nav>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-7">
        <h1 class="text-2xl font-black tracking-tight">Keranjang belanja</h1>

        @if(!$cart || $cart->items->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-[#D8D5CC] bg-white px-5 py-16 text-center">
                <svg class="mx-auto size-10 text-[#b8b5aa]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                <p class="mt-4 text-lg font-black">Keranjang masih kosong</p>
                <p class="mt-1 text-sm text-[#85877D]">Tambahkan menu favoritmu dari halaman utama.</p>
                <a href="{{ route('home') }}#menu" class="mt-5 inline-flex h-11 items-center gap-2 rounded-xl bg-[#E34B1B] px-5 text-sm font-bold text-white hover:bg-[#C93D14]">
                    Lihat menu →
                </a>
            </div>
        @else
            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
                {{-- Items --}}
                <div class="space-y-3">
                    @foreach($cart->items as $item)
                    <div class="flex items-center gap-4 rounded-2xl border border-[#EAE7DF] bg-white p-4">
                        <div class="size-16 shrink-0 overflow-hidden rounded-xl bg-[#F6EEDC]">
                            @if($item->product->imageUrl())
                                <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product->name }}" class="size-full object-cover" />
                            @else
                                <div class="grid size-full place-items-center text-3xl">🥗</div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold">{{ $item->product->name }}</p>
                            <p class="text-xs text-[#85877D]">{{ $item->product->category->name }}</p>
                            <p class="mt-1 text-sm font-black text-[#E34B1B]">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('cart-items.update', $item) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}" />
                                <button type="submit" class="grid size-8 place-items-center rounded-lg border border-[#EAE7DF] text-[#85877D] transition hover:border-[#E34B1B]/40 hover:text-[#E34B1B]">−</button>
                            </form>
                            <span class="w-8 text-center text-sm font-bold">{{ $item->quantity }}</span>
                            <form method="POST" action="{{ route('cart-items.update', $item) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}" />
                                <button type="submit" class="grid size-8 place-items-center rounded-lg border border-[#EAE7DF] text-[#85877D] transition hover:border-[#E34B1B]/40 hover:text-[#E34B1B]">+</button>
                            </form>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                            <form method="POST" action="{{ route('cart-items.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="mt-1 text-xs text-[#85877D] hover:text-[#D83D32]">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Summary --}}
                <div class="h-fit rounded-2xl border border-[#EAE7DF] bg-white p-6">
                    <h2 class="text-sm font-extrabold tracking-wide text-[#85877D]">RINGKASAN PESANAN</h2>
                    <div class="mt-4 space-y-2">
                        @foreach($cart->items as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-[#72756b]">{{ $item->product->name }} ×{{ $item->quantity }}</span>
                                <span class="font-semibold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 flex justify-between border-t border-[#F0EEE8] pt-4 text-base font-black">
                        <span>Total</span>
                        <span class="text-[#E34B1B]">Rp {{ number_format($cart->totalPrice(), 0, ',', '.') }}</span>
                    </div>
                    @if($settings->is_open)
                        <a href="{{ route('checkout.create') }}" class="mt-5 flex h-12 w-full items-center justify-center rounded-xl bg-[#E34B1B] font-bold text-white transition hover:bg-[#C93D14]">
                            Lanjut ke checkout →
                        </a>
                    @else
                        <div class="mt-5 rounded-xl bg-[#fbe9e6] p-3 text-center text-xs font-semibold text-[#D83D32]">
                            Kantin sedang tutup. Silakan coba lagi nanti.
                        </div>
                    @endif
                    <a href="{{ route('home') }}#menu" class="mt-3 flex h-11 w-full items-center justify-center rounded-xl border border-[#EAE7DF] text-sm font-semibold text-[#72756b] transition hover:border-[#E34B1B]/40 hover:text-[#E34B1B]">
                        Tambah menu lagi
                    </a>
                </div>
            </div>
        @endif
    </main>
</div>
@endsection
