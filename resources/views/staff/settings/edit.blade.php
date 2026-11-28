@extends('layouts.staff')

@section('title', 'Pengaturan Kantin')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-black">Pengaturan Kantin</h1>
    <p class="mt-1 text-sm text-[#85877D]">Atur status buka/tutup dan jam operasional kantin.</p>
</div>

<form method="POST" action="{{ route('staff.settings.update') }}" class="max-w-xl space-y-5">
    @csrf @method('PATCH')

    <div class="rounded-2xl border border-[#EAE7DF] bg-white p-6 space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-bold">Status Kantin</p>
                <p class="text-sm text-[#85877D]">Aktifkan untuk menerima pesanan.</p>
            </div>
            <label class="relative inline-flex cursor-pointer items-center">
                <input type="checkbox" name="is_open" value="1" {{ $settings->is_open ? 'checked' : '' }} class="sr-only peer" />
                <div class="h-6 w-11 rounded-full bg-[#D8D5CC] transition peer-checked:bg-[#E34B1B] peer-focus:ring-4 peer-focus:ring-[#E34B1B]/20 after:absolute after:left-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5"></div>
            </label>
        </div>

        <div class="grid gap-2">
            <label class="text-sm font-semibold">Nama Kantin</label>
            <input name="store_name" value="{{ $settings->store_name }}" required
                class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Jam Buka</label>
                <input name="opening_time" type="time" value="{{ $settings->opening_time }}" required
                    class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
            </div>
            <div class="grid gap-2">
                <label class="text-sm font-semibold">Jam Tutup</label>
                <input name="closing_time" type="time" value="{{ $settings->closing_time }}" required
                    class="h-11 rounded-xl border border-[#EAE7DF] px-4 text-sm outline-none focus:border-[#E34B1B]/50" />
            </div>
        </div>

        <div class="grid gap-2">
            <label class="text-sm font-semibold">Deskripsi (opsional)</label>
            <textarea name="store_description" rows="2"
                class="rounded-xl border border-[#EAE7DF] px-4 py-2.5 text-sm outline-none focus:border-[#E34B1B]/50 resize-none">{{ $settings->store_description }}</textarea>
        </div>
    </div>

    <button type="submit" class="w-full h-11 rounded-xl bg-[#E34B1B] font-bold text-white transition hover:bg-[#C93D14]">
        Simpan pengaturan
    </button>
</form>
@endsection
