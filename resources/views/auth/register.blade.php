@extends('layouts.auth')

@section('title', 'Daftar KantinGO')

@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
        <span class="grid size-10 place-items-center rounded-[14px] bg-[#E34B1B] text-white">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </span>
        <span class="text-lg font-black tracking-tight text-[#242A21]">Kantin<span class="text-[#E34B1B]">GO</span></span>
    </a>
</div>

<p class="text-2xl font-black text-[#252920]">Buat akun siswa</p>
<p class="mt-1 mb-6 text-sm text-[#85877D]">Daftar untuk mulai memesan menu kantin.</p>

@if($errors->any())
    <div class="mb-4 rounded-xl border border-[#D83D32]/20 bg-[#FCECE6] p-3 text-xs text-[#8f3027]">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
    @csrf

    <div class="grid gap-2">
        <label for="name" class="text-sm font-semibold">Nama lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" required autofocus
            class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10 @error('name') border-red-400 @enderror" />
    </div>

    <div class="grid gap-2">
        <label for="nis" class="text-sm font-semibold">NIS</label>
        <input id="nis" name="nis" value="{{ old('nis') }}" required
            class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10 @error('nis') border-red-400 @enderror" />
    </div>

    <div class="grid gap-2">
        <label for="class_name" class="text-sm font-semibold">Kelas</label>
        <input id="class_name" name="class_name" value="{{ old('class_name') }}" required
            placeholder="Contoh: XI TKJ 2"
            class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10 @error('class_name') border-red-400 @enderror" />
    </div>

    <div class="grid gap-2">
        <label for="password" class="text-sm font-semibold">Kata sandi</label>
        <input id="password" name="password" type="password" required minlength="8"
            class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
    </div>

    <div class="grid gap-2">
        <label for="password_confirmation" class="text-sm font-semibold">Konfirmasi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
            class="h-11 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
    </div>

    <button type="submit"
        class="mt-1 h-11 rounded-xl bg-[#E34B1B] font-bold text-white transition hover:bg-[#C93D14] focus:ring-4 focus:ring-[#E34B1B]/30">
        Daftar sebagai siswa
    </button>

    <p class="text-center text-sm text-[#85877D]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-[#E34B1B] hover:underline">Masuk</a>
    </p>
</form>
@endsection
