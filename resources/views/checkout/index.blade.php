@extends('layouts.app')

@section('title', 'Checkout — KantinGO')

@section('content')
<div class="min-h-screen bg-[#FAF9F5]">
    <header class="sticky top-0 z-30 border-b border-[#EAE7DF] bg-[#FAF9F5]/95 backdrop-blur">
        <nav class="mx-auto flex h-16 max-w-4xl items-center gap-4 px-4 sm:px-7">
            <a href="{{ route('cart.show') }}" class="text-sm font-bold text-[#E34B1B]">← Kembali ke keranjang</a>
            <span class="text-[#EAE7DF]">|</span>
            <span class="text-sm font-black">Checkout</span>
        </nav>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-7">
        <h1 class="text-2xl font-black tracking-tight">Checkout</h1>
        <p class="mt-1 text-sm text-[#85877D]">Lengkapi detail pengambilan dan pembayaran.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl border border-[#D83D32]/20 bg-[#FCECE6] p-3 text-sm text-[#8f3027]">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
            @csrf

            <div class="space-y-5">
                {{-- Fulfillment --}}
                <div class="rounded-2xl border border-[#EAE7DF] bg-white p-5">
                    <h2 class="font-extrabold text-[#252920]">Metode pengambilan</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 border-[#EAE7DF] p-4 transition has-[:checked]:border-[#E34B1B] has-[:checked]:bg-[#FFF5F0]">
                            <input type="radio" name="fulfillment_method" value="pickup" class="mt-1 accent-[#E34B1B]" checked />
                            <div>
                                <p class="font-bold">Ambil sendiri</p>
                                <p class="mt-0.5 text-xs text-[#85877D]">Ambil pesanan langsung di kantin.</p>
                            </div>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 border-[#EAE7DF] p-4 transition has-[:checked]:border-[#E34B1B] has-[:checked]:bg-[#FFF5F0]">
                            <input type="radio" name="fulfillment_method" value="delivery" class="mt-1 accent-[#E34B1B]" id="delivery-radio" />
                            <div>
                                <p class="font-bold">Antar ke kelas</p>
                                <p class="mt-0.5 text-xs text-[#85877D]">Petugas mengantarkan ke lokasi kelas.</p>
                            </div>
                        </label>
                    </div>

                    <div id="delivery-fields" class="mt-4 hidden grid gap-3 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <label class="text-sm font-semibold">Gedung / Blok</label>
                            <input name="location_block" value="{{ old('location_block') }}" placeholder="Contoh: Gedung A"
                                class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
                        </div>
                        <div class="grid gap-2">
                            <label class="text-sm font-semibold">Ruang / Kelas</label>
                            <input name="location_room" value="{{ old('location_room') }}" placeholder="Contoh: XI TKJ 2"
                                class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
                        </div>
                    </div>
                </div>

                {{-- Payment --}}
                <div class="rounded-2xl border border-[#EAE7DF] bg-white p-5">
                    <h2 class="font-extrabold text-[#252920]">Metode pembayaran</h2>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 border-[#EAE7DF] p-4 transition has-[:checked]:border-[#E34B1B] has-[:checked]:bg-[#FFF5F0]">
                            <input type="radio" name="payment_method" value="cash" class="mt-1 accent-[#E34B1B]" checked />
                            <div>
                                <p class="font-bold">Tunai</p>
                                <p class="mt-0.5 text-xs text-[#85877D]">Bayar langsung saat pengambilan.</p>
                            </div>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 border-[#EAE7DF] p-4 transition has-[:checked]:border-[#E34B1B] has-[:checked]:bg-[#FFF5F0]">
                            <input type="radio" name="payment_method" value="qris" class="mt-1 accent-[#E34B1B]" />
                            <div>
                                <p class="font-bold">QRIS</p>
                                <p class="mt-0.5 text-xs text-[#85877D]">Scan QR di kantin saat ambil.</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="rounded-2xl border border-[#EAE7DF] bg-white p-5">
                    <h2 class="font-extrabold text-[#252920]">Catatan (opsional)</h2>
                    <textarea name="notes" rows="3" placeholder="Contoh: Tanpa pedas, tambah nasi..."
                        class="mt-3 w-full rounded-xl border border-[#EAE7DF] bg-white px-4 py-3 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10 resize-none">{{ old('notes') }}</textarea>
                </div>
            </div>

            {{-- Order Summary --}}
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
                <button type="submit" class="mt-5 flex h-12 w-full items-center justify-center rounded-xl bg-[#E34B1B] font-bold text-white transition hover:bg-[#C93D14]">
                    Pesan sekarang →
                </button>
                <p class="mt-3 text-center text-xs text-[#85877D]">
                    Dengan memesan, kamu setuju dengan ketentuan kantin.
                </p>
            </div>
        </form>
    </main>
</div>

<script>
const deliveryRadio = document.getElementById('delivery-radio');
const deliveryFields = document.getElementById('delivery-fields');
document.querySelectorAll('input[name=fulfillment_method]').forEach(radio => {
    radio.addEventListener('change', () => {
        deliveryFields.classList.toggle('hidden', radio.value !== 'delivery' || !radio.checked);
    });
});
</script>
@endsection
