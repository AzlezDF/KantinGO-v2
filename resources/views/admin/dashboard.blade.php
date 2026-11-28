@extends('layouts.staff')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-black">Dashboard Admin</h1>
    <p class="mt-1 text-sm text-[#85877D]">Ringkasan performa KantinGO hari ini.</p>
</div>

{{-- Stats --}}
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach([
        ['Total Pesanan', $totalOrders, '📋', 'text-[#E34B1B]'],
        ['Total Pendapatan', 'Rp '.number_format($totalRevenue, 0, ',', '.'), '💰', 'text-[#397A4B]'],
        ['Total Produk', $totalProducts, '🍱', 'text-[#E34B1B]'],
        ['Total Siswa', $totalStudents, '🧑‍🎓', 'text-[#397A4B]'],
    ] as [$label, $value, $icon, $color])
    <div class="rounded-2xl border border-[#EAE7DF] bg-white p-5">
        <div class="flex items-center gap-3">
            <span class="text-2xl">{{ $icon }}</span>
            <div>
                <p class="text-[10px] font-extrabold tracking-widest text-[#85877D]">{{ strtoupper($label) }}</p>
                <p class="text-xl font-black {{ $color }}">{{ $value }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px]">
    {{-- Recent Orders --}}
    <div class="rounded-2xl border border-[#EAE7DF] bg-white overflow-hidden">
        <div class="border-b border-[#EAE7DF] px-5 py-4">
            <h2 class="font-black">Pesanan Terbaru</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#FAF9F5]">
                <tr>
                    <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">NO. PESANAN</th>
                    <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">SISWA</th>
                    <th class="px-5 py-3 text-left text-[10px] font-extrabold tracking-widest text-[#85877D]">STATUS</th>
                    <th class="px-5 py-3 text-right text-[10px] font-extrabold tracking-widest text-[#85877D]">TOTAL</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F0EEE8]">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-[#FAF9F5]">
                    <td class="px-5 py-3 font-mono text-xs text-[#85877D]">{{ $order->order_number }}</td>
                    <td class="px-5 py-3">
                        <p class="font-semibold">{{ $order->user->name }}</p>
                        <p class="text-xs text-[#85877D]">{{ $order->user->class_name }}</p>
                    </td>
                    <td class="px-5 py-3">
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold
                            @if($order->status === 'completed') bg-[#EEF1E7] text-[#397A4B]
                            @elseif($order->status === 'rejected') bg-[#FCECE6] text-[#D83D32]
                            @else bg-[#FFF5F0] text-[#E34B1B] @endif">
                            {{ $order->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-5 py-10 text-center text-[#85877D]">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Top Products --}}
    <div class="rounded-2xl border border-[#EAE7DF] bg-white overflow-hidden h-fit">
        <div class="border-b border-[#EAE7DF] px-5 py-4">
            <h2 class="font-black">Produk Terlaris</h2>
        </div>
        <div class="divide-y divide-[#F0EEE8]">
            @forelse($topProducts as $i => $product)
            <div class="flex items-center gap-3 px-5 py-3">
                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-[#EEF1E7] text-xs font-black text-[#397A4B]">{{ $i+1 }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ $product->name }}</p>
                    <p class="text-xs text-[#85877D]">{{ $product->sold_count }} terjual</p>
                </div>
                <span class="text-sm font-black text-[#E34B1B]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-sm text-[#85877D]">Belum ada data.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
