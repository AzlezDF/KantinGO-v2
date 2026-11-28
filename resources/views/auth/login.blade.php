@extends('layouts.auth')

@section('title', 'Masuk KantinGO')

@section('content')
<div class="mb-7 flex items-center gap-3">
    <span class="grid size-12 place-items-center rounded-2xl bg-[#E34B1B] text-white">
        <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
    </span>
    <div>
        <p class="text-xl font-black tracking-tight text-[#242A21]">Kantin<span class="text-[#E34B1B]">GO</span></p>
        <p class="text-xs text-[#85877D]">Smart School Canteen</p>
    </div>
</div>

<h1 class="text-2xl font-black tracking-tight text-[#252920]">Selamat datang di KantinGO</h1>
<p class="mt-2 mb-7 text-sm leading-6 text-[#85877D]">
    Masuk untuk menemukan menu favorit dan pesan langsung dari kelas.
</p>

@if($errors->any())
    <div class="mb-5 rounded-xl border border-[#D83D32]/20 bg-[#FCECE6] p-3 text-xs text-[#8f3027]">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
    @csrf
    <div class="grid gap-2">
        <label for="nis" class="text-sm font-semibold text-[#252920]">NIS</label>
        <input id="nis" name="nis" value="{{ old('nis') }}" required autofocus autocomplete="username"
            placeholder="Masukkan NIS"
            class="h-12 rounded-xl border border-[#EAE7DF] bg-white px-4 text-sm outline-none transition focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10 @error('nis') border-red-400 @enderror" />
    </div>

    <div class="grid gap-2">
        <label for="password" class="text-sm font-semibold text-[#252920]">Kata sandi</label>
        <div class="relative">
            <svg class="absolute top-3.5 left-3 size-4 text-[#85877D]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="h-12 w-full rounded-xl border border-[#EAE7DF] bg-white pr-11 pl-10 text-sm outline-none transition focus:border-[#E34B1B]/50 focus:ring-4 focus:ring-[#E34B1B]/10" />
            <button type="button" onclick="togglePwd()" class="absolute top-3.5 right-3 text-[#85877D]" aria-label="Tampilkan kata sandi">
                <svg id="eye-icon" class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="checkbox" name="remember" id="remember" class="rounded" />
        <label for="remember" class="text-sm text-[#85877D]">Ingat saya</label>
    </div>

    <button type="submit"
        class="mt-1 h-12 w-full rounded-xl bg-[#E34B1B] font-bold text-white transition hover:bg-[#C93D14] focus:outline-none focus:ring-4 focus:ring-[#E34B1B]/30">
        Masuk
    </button>
</form>

<p class="mt-6 text-center text-sm text-[#85877D]">
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-bold text-[#E34B1B] hover:underline">Daftar sekarang</a>
</p>

<script>
function togglePwd() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
