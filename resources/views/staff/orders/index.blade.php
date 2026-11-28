@extends('layouts.staff')

@section('title', 'Pesanan — Staff')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-black tracking-tight">Manajemen Pesanan</h1>
        <p class="mt-1 text-sm text-[#85877D]">Kelola dan perbarui status pesanan siswa.</p>
    </div>
    <div class="flex gap-2 text-sm font-semibold">
        <a href="{{ route('staff.orders.index', ['status' => 'active']) }}"
           class="rounded-xl px-4 py-2 transition {{ $status === 'active' ? 'bg-[#242A21] text-white' : 'border border-[#EAE7DF] bg-white text-[#72756b] hover:border-[#E34B1B]/40' }}">
            Aktif {{ $status === 'active' ? "({$pendingCount})" : '' }}
        </a>
        <a href="{{ route('staff.orders.index', ['status' => 'completed']) }}"
           class="rounded-xl px-4 py-2 transition {{ $status === 'completed' ? 'bg-[#242A21] text-white' : 'border border-[#EAE7DF] bg-white text-[#72756b] hover:border-[#E34B1B]/40' }}">
            Selesai
        </a>
        <a href="{{ route('staff.orders.index', ['status' => 'rejected']) }}"
           class="rounded-xl px-4 py-2 transition {{ $status === 'rejected' ? 'bg-[#242A21] text-white' : 'border border-[#EAE7DF] bg-white text-[#72756b] hover:border-[#E34B1B]/40' }}">
            Ditolak
        </a>
    </div>
</div>

@if($orders->isEmpty())
    <div class="rounded-2xl border border-dashed border-[#D8D5CC] bg-white p-16 text-center">
        <p class="font-bold text-[#85877D]">Tidak ada pesanan {{ $status === 'active' ? 'aktif' : ($status === 'completed' ? 'yang selesai' : 'yang ditolak') }}.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="overflow-hidden rounded-2xl border border-[#EAE7DF] bg-white">
            <div class="flex flex-wrap items-start justify-between gap-4 p-5">
                <div>
                    <div class="flex items-center gap-2">
                        <p class="font-mono text-xs text-[#85877D]">{{ $order->order_number }}</p>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold
                            @if($order->status === 'completed') bg-[#EEF1E7] text-[#397A4B]
                            @elseif($order->status === 'rejected') bg-[#FCECE6] text-[#D83D32]
                            @else bg-[#FFF5F0] text-[#E34B1B] @endif">
                            {{ $order->statusLabel() }}
                        </span>
                    </div>
                    <p class="mt-1 font-bold">{{ $order->user->name }} <span class="font-normal text-sm text-[#85877D]">· {{ $order->user->class_name }}</span></p>
                    <p class="mt-1 text-sm text-[#85877D]">
                        {{ $order->items->map(fn($i) => "{$i->quantity}× {$i->product_name}")->join(', ') }}
                    </p>
                    <p class="mt-1 text-xs text-[#85877D]">
                        {{ $order->fulfillment_method === 'delivery' ? "📍 Antar ke {$order->location_block} · {$order->location_room}" : '🏪 Ambil sendiri' }}
                        · {{ $order->paymentMethodLabel() }} · {{ $order->paymentStatusLabel() }}
                    </p>
                    @if($order->notes)
                        <p class="mt-1 text-xs text-[#85877D]">📝 {{ $order->notes }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-lg font-black text-[#E34B1B]">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    <p class="text-xs text-[#85877D]">{{ $order->created_at->locale('id')->diffForHumans() }}</p>
                </div>
            </div>

            @if(!in_array($order->status, ['completed', 'rejected']))
            <div class="flex flex-wrap gap-2 border-t border-[#F0EEE8] bg-[#FAF9F5] px-5 py-3">
                <form method="POST" action="{{ route('staff.orders.update-status', $order) }}">
                    @csrf @method('PATCH')
                    @php
                    $nextStatus = match($order->status) {
                        'awaiting_confirmation' => ['accepted' => 'Terima pesanan', 'rejected' => 'Tolak'],
                        'accepted' => ['preparing' => 'Mulai siapkan'],
                        'preparing' => $order->fulfillment_method === 'delivery' ? ['ready_for_delivery' => 'Siap diantar'] : ['ready_for_pickup' => 'Siap diambil'],
                        'ready_for_delivery' => ['delivering' => 'Sedang diantar'],
                        'delivering' => ['completed' => 'Selesai diantar'],
                        'ready_for_pickup' => ['completed' => 'Selesai diambil'],
                        default => [],
                    };
                    @endphp
                    @foreach($nextStatus as $value => $label)
                        <button name="status" value="{{ $value }}" type="submit"
                            class="rounded-xl px-4 py-2 text-xs font-bold transition
                            @if($value === 'rejected') border border-[#D83D32]/30 text-[#D83D32] hover:bg-[#FCECE6]
                            @else bg-[#242A21] text-white hover:bg-[#E34B1B] @endif">
                            {{ $label }}
                        </button>
                    @endforeach
                </form>

                {{-- Payment status --}}
                @if($order->payment_status !== 'paid')
                <form method="POST" action="{{ route('staff.orders.update-payment', $order) }}">
                    @csrf @method('PATCH')
                    @if($order->payment_status === 'unpaid')
                        <button name="payment_status" value="awaiting_verification" type="submit"
                            class="rounded-xl border border-[#EAE7DF] px-4 py-2 text-xs font-bold text-[#72756b] transition hover:border-[#E34B1B]/40">
                            Tandai menunggu verifikasi
                        </button>
                    @elseif($order->payment_status === 'awaiting_verification')
                        <button name="payment_status" value="paid" type="submit"
                            class="rounded-xl border border-[#397A4B]/30 bg-[#EEF1E7] px-4 py-2 text-xs font-bold text-[#397A4B] transition hover:bg-[#DCE8D7]">
                            Konfirmasi bayar
                        </button>
                    @endif
                </form>
                @endif
            </div>
            @endif
        </div>
        @endforeach
    </div>
@endif
@endsection
