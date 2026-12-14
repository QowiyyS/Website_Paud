@extends('layouts.app')

@section('title', 'Login Masuk | PAUD Haqqul Yaqin')

@section('content')
<style>
    .paud-auth-wrapper { min-height: 100vh; display: flex; flex-direction: column; background-color: #FFF8ED; }
    .paud-auth-left { display: none; }
    .paud-auth-right { flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 1.5rem 1rem; background-color: #FFF8ED; }
    .paud-auth-card { width: 100%; max-width: 440px; background-color: #fff; border-radius: 1.5rem; padding: 1.5rem 1.25rem; box-shadow: 0 20px 45px -15px rgba(23, 37, 84, .12); border: 1px solid #ffedd5; }
    .paud-input-field { width: 100%; border-radius: .9rem; border: 1.5px solid #e2e8f0; background-color: #f8fafc; padding: .75rem 2.75rem !important; font-size: .875rem; font-weight: 500; color: #1e293b; transition: all .2s ease; }
    .paud-input-field:focus { outline: none; border-color: #f97316; background-color: #fff; box-shadow: 0 0 0 4px #ffedd5; }
    @media (min-width: 480px) {
        .paud-auth-right { padding: 2.25rem 1.5rem; }
        .paud-auth-card { border-radius: 1.75rem; padding: 2.25rem 2rem; }
    }
    @media (min-width: 1024px) {
        .paud-auth-wrapper { flex-direction: row; }
        .paud-auth-left { display: flex; width: 52%; position: relative; flex-direction: column; justify-content: space-between; overflow: hidden; background-color: #172554; padding: 2.25rem; color: #fff; }
        .paud-auth-right { width: 48%; background-color: #fff; padding: 2rem 2.25rem; }
        .paud-auth-card { box-shadow: none; border: none; padding: 0; }
    }
    @media (min-width: 1280px) {
        .paud-auth-left { padding: 3rem; }
        .paud-auth-right { padding: 2.5rem 3rem; }
    }
</style>

<div class="paud-auth-wrapper">
    <div class="paud-auth-left">
        <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Suasana Belajar PAUD Haqqul Yaqin" style="opacity: .42;" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-950/90 via-blue-900/75 to-orange-950/50"></div>

        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-3">
                <div class="flex items-center gap-2 rounded-2xl bg-white/95 p-2 shadow-md">
                    <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan" class="h-9 w-9 object-contain">
                    <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD" class="h-9 w-9 object-contain">
                </div>
                <div>
                    <span class="block text-base font-black tracking-tight text-white">PAUD Haqqul Yaqin</span>
                    <span class="block text-xs font-medium text-blue-200">Yayasan Hidayatullah Haqqul Yaqin</span>
                </div>
            </a>
            <a href="{{ route('landing') }}" class="rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-sm transition hover:bg-white hover:text-blue-950">← Beranda</a>
        </div>

        <div class="relative z-10 my-auto max-w-xl py-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-orange-300/30 bg-orange-500/20 px-4 py-1.5 text-xs font-bold text-orange-200"><span>✦</span> Sistem Informasi &amp; Rapor Digital</div>
            <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight text-white">Bersama Mendampingi <span class="text-orange-400">Tumbuh Kembang</span> Si Kecil.</h1>
            <p class="mt-4 text-sm leading-relaxed text-blue-100/90">Satu portal terpadu untuk memantau perkembangan belajar anak, mengelola data administrasi kelas, serta melihat laporan capaian perkembangan secara praktis dan transparan.</p>

        </div>

        <div class="relative z-10 flex items-center justify-between border-t border-white/15 pt-5 text-xs text-blue-200"><span>Belajar • Bermain • Bertumbuh</span><span>Mertoyudan, Kab. Magelang</span></div>
    </div>

    <div class="paud-auth-right">
        <div class="paud-auth-card">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-2 lg:hidden">
                <a href="{{ route('landing') }}" class="inline-flex min-w-0 items-center gap-2">
                    <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan" class="h-8 w-8 shrink-0 object-contain sm:h-10 sm:w-10">
                    <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD" class="h-8 w-8 shrink-0 object-contain sm:h-10 sm:w-10">
                    <span class="truncate text-xs font-black text-blue-950 sm:text-sm">PAUD Haqqul Yaqin</span>
                </a>
                <a href="{{ route('landing') }}" class="shrink-0 text-xs font-bold text-slate-500 transition hover:text-orange-600">← Beranda</a>
            </div>

            <div>
                <span class="inline-block rounded-full bg-orange-100 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-orange-700">Portal Masuk Akun</span>
                <h2 class="mt-3 text-2xl font-black tracking-tight text-blue-950 sm:text-3xl">Selamat Datang</h2>
                <p class="mt-1.5 text-xs leading-relaxed text-slate-500 sm:text-sm">Masukkan <strong class="text-slate-700">Kode Login / Username</strong> dan kata sandi yang diberikan oleh pihak sekolah.</p>
            </div>

            @if(session('error'))<div class="mt-5 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs font-semibold text-red-700">{{ session('error') }}</div>@endif
            @if(session('info'))<div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 p-3.5 text-xs font-semibold text-blue-700">{{ session('info') }}</div>@endif
            @if(session('success'))<div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs font-semibold text-emerald-700">{{ session('success') }}</div>@endif

            <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="kode_login" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">Kode Login / Username</label>
                    <div class="relative mt-1.5">
                        <span style="left: 14px;" class="pointer-events-none absolute inset-y-0 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg></span>
                        <input type="text" name="kode_login" id="kode_login" value="{{ old('kode_login') }}" required autofocus placeholder="Contoh: a001 / g001 / w001" class="paud-input-field @error('kode_login') border-red-400 bg-red-50 @enderror">
                    </div>
                    @error('kode_login')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">Kata Sandi</label>
                    <div class="relative mt-1.5">
                        <span style="left: 14px;" class="pointer-events-none absolute inset-y-0 flex items-center text-slate-400"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg></span>
                        <input type="password" name="password" id="password" required placeholder="Masukkan kata sandi" class="paud-input-field @error('password') border-red-400 bg-red-50 @enderror">
                        <button type="button" onclick="togglePassword()" title="Tampilkan/Sembunyikan Sandi" style="right: 14px;" class="absolute inset-y-0 flex cursor-pointer items-center text-slate-400 transition hover:text-slate-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg></button>
                    </div>
                    @error('password')<p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs"><label class="flex cursor-pointer select-none items-center gap-2 text-slate-600"><input type="checkbox" name="remember" class="rounded border-slate-300 text-orange-500 focus:ring-orange-400"><span>Ingat saya</span></label><span class="text-[11px] font-medium text-slate-400">Lupa sandi? Hubungi Admin PAUD</span></div>
                <button type="submit" class="w-full cursor-pointer rounded-2xl bg-orange-500 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-orange-200 transition duration-200 hover:bg-orange-600 active:scale-[.99]">Masuk ke Portal →</button>
            </form>

            <div class="mt-7 rounded-2xl border border-orange-200/70 bg-[#FFF8ED] p-4 text-xs text-slate-600">
                <p class="mb-2.5 flex items-center gap-1.5 font-extrabold text-blue-950"><span>🔑</span> Akun Uji Coba Cepat:</p>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                    <div class="rounded-xl border border-blue-100 bg-white p-2.5 shadow-sm"><p class="font-bold text-blue-800">1. Admin</p><p class="mt-0.5 text-[11px]">User: <code class="font-mono font-bold text-blue-600">a001</code></p><p class="text-[11px]">Pass: <code class="font-mono font-bold text-blue-600">admin123</code></p></div>
                    <div class="rounded-xl border border-emerald-100 bg-white p-2.5 shadow-sm"><p class="font-bold text-emerald-800">2. Guru</p><p class="mt-0.5 text-[11px]">User: <code class="font-mono font-bold text-emerald-600">g001</code></p><p class="text-[11px]">Pass: <code class="font-mono font-bold text-emerald-600">guru123</code></p></div>
                    <div class="rounded-xl border border-orange-100 bg-white p-2.5 shadow-sm"><p class="font-bold text-orange-800">3. Wali Murid</p><p class="mt-0.5 text-[11px]">User: <code class="font-mono font-bold text-orange-600">w001</code></p><p class="text-[11px]">Pass: <code class="font-mono font-bold text-orange-600">wali123</code></p></div>
                </div>
            </div>

            <div class="mt-6 text-center"><a href="{{ route('landing') }}" class="text-xs font-bold text-slate-400 transition hover:text-blue-950">← Kembali ke Halaman Utama PAUD Haqqul Yaqin</a></div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection