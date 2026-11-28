@extends('layouts.app')

@section('title', 'Pesanan Saya — KantinGO')

@section('content')
<div class="min-h-screen bg-[#FAF9F5]">
    <header class="sticky top-0 z-30 border-b border-[#EAE7DF] bg-[#FAF9F5]/95 backdrop-blur">
        <nav class="mx-auto flex h-16 max-w-3xl items-center gap-4 px-4 sm:px-7">
            <a href="{{ route('home') }}" class="text-sm font-bold text-[#E34B1B]">← Kembali ke menu</a>
        </nav>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-7">
        <h1 class="text-3xl font-black tracking-tight">Riwayat pesanan</h1>
        <p class="mt-1 text-sm text-[#85877D]">Status pesanan diperbarui secara real-time oleh petugas kantin.</p>

        @if(session('success'))
            <div class="mt-4 rounded-xl bg-[#EEF1E7] p-4 text-sm font-semibold text-[#397A4B]">
                {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())
            <div class="mt-8 rounded-2xl bg-white p-10 text-center shadow-sm">
                <svg class="mx-auto size-10 text-[#b8b5aa]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="mt-4 font-black">Belum ada pesanan.</p>
                <a href="{{ route('home') }}#menu" class="mt-3 inline-flex h-10 items-center gap-2 rounded-xl bg-[#E34B1B] px-5 text-sm font-bold text-white hover:bg-[#C93D14]">Mulai pesan</a>
            </div>
        @else
            <div class="mt-6 space-y-4">
                @foreach($orders as $order)
                @php
                    $steps = $order->fulfillment_method === 'delivery'
                        ? ['awaiting_confirmation','accepted','preparing','ready_for_delivery','delivering','completed']
                        : ['awaiting_confirmation','accepted','preparing','ready_for_pickup','completed'];
                    $stepLabels = [
                        'awaiting_confirmation' => 'Menunggu konfirmasi',
                        'accepted' => 'Pesanan diterima',
                        'preparing' => 'Sedang dibuat',
                        'ready_for_delivery' => 'Siap diantar ke lokasi',
                        'delivering' => 'Sedang diantar',
                        'ready_for_pickup' => 'Siap diambil di kantin',
                        'completed' => 'Pesanan selesai',
                    ];
                    $currentIndex = array_search($order->status, $steps);
                @endphp
                <article class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-xs text-[#85877D]">{{ $order->order_number }}</p>
                            <h2 class="font-bold">
                                {{ $order->items->map(fn($i) => "{$i->quantity}× {$i->product_name}")->join(', ') }}
                            </h2>
                            <p class="mt-1 text-sm text-[#85877D]">{{ $order->created_at->locale('id')->diffForHumans() }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-bold
                            @if($order->status === 'completed') bg-[#EEF1E7] text-[#397A4B]
                            @elseif($order->status === 'rejected') bg-[#FCECE6] text-[#D83D32]
                            @else bg-[#FFF5F0] text-[#E34B1B] @endif">
                            {{ $order->statusLabel() }}
                        </span>
                    </div>

                    {{-- Progress --}}
                    <div class="mt-4 rounded-xl bg-[#FAF9F5] p-4">
                        <p class="text-[10px] font-extrabold tracking-[.12em] text-[#85877D]">PROGRES PESANAN · DIPERBARUI OTOMATIS</p>
                        @if($order->status === 'rejected')
                            <p class="mt-2 text-sm font-bold text-[#D83D32]">Pesanan ditolak oleh petugas.</p>
                        @else
                            <ol class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($steps as $i => $step)
                                @php
                                    $isDone = $order->status === 'completed' || ($currentIndex !== false && $i < $currentIndex);
                                    $isCurrent = $step === $order->status;
                                @endphp
                                <li class="flex items-center gap-2 text-xs">
                                    <span class="grid size-5 shrink-0 place-items-center rounded-full text-[10px] font-black {{ ($isDone || $isCurrent) ? 'bg-[#397A4B] text-white' : 'bg-[#EAE7DF] text-[#85877D]' }}">
                                        {{ $isDone ? '✓' : ($i + 1) }}
                                    </span>
                                    <span class="{{ $isCurrent ? 'font-extrabold text-[#397A4B]' : ($isDone ? 'font-semibold' : 'text-[#85877D]') }}">
                                        {{ $stepLabels[$step] ?? $step }}
                                    </span>
                                </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>

                    <div class="mt-4 flex flex-wrap justify-between gap-2 border-t border-[#EAE7DF] pt-4 text-sm">
                        <span class="text-[#85877D]">
                            {{ $order->fulfillment_method === 'delivery' ? "{$order->location_block} · {$order->location_room}" : 'Ambil sendiri di kantin' }}
                            · {{ $order->paymentMethodLabel() }} ({{ $order->paymentStatusLabel() }})
                        </span>
                        <b>Rp {{ number_format($order->total, 0, ',', '.') }}</b>
                    </div>
                </article>
                @endforeach
            </div>
        @endif
    </main>
</div>
@endsection
