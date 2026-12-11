@extends('layouts.app')

@section('title', 'GTK (Guru & Tenaga Kependidikan) | PAUD Haqqul Yaqin')

@section('content')

<style>
    @keyframes status-pulse {
        0%, 100% { transform: scale(.7); opacity: .3; }
        50% { transform: scale(1.65); opacity: .95; }
    }

    @keyframes hero-fade-up {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-fade-up {
        opacity: 0;
        transform: translateY(24px);
    }

    .hero-fade-up.is-visible {
        animation: hero-fade-up 0.9s cubic-bezier(.22, 1, .36, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-fade-up,
        .hero-fade-up.is-visible {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }

    .nav-dropdown {
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
        transform: translateY(6px);
        transition: opacity 180ms ease, transform 180ms ease, visibility 180ms ease;
    }

    .group:not(.dropdown-closed):hover > .nav-dropdown {
        visibility: visible;
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }

    .nav-dropdown > a {
        white-space: nowrap;
        transition: transform 180ms ease, background-color 180ms ease, color 180ms ease;
    }

    .nav-dropdown > a:hover {
        transform: translateX(6px);
    }

    .gtk-card {
        position: relative;
        transition:
            transform 450ms cubic-bezier(.22, 1, .36, 1),
            box-shadow 450ms ease,
            border-color 350ms ease;
    }

    .gtk-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 24px 48px rgba(30, 64, 120, .14), 0 8px 20px rgba(249, 115, 22, .08);
        border-color: rgba(251, 146, 60, .6);
    }

    /* ===== GRID GTK (3 KOLOM) ===== */
    .gtk-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 2rem;
        max-width: 1000px;
        margin: 3.5rem auto 0;
    }

    @media (max-width: 900px) {
        .gtk-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 600px) {
        .gtk-grid { grid-template-columns: 1fr; max-width: 340px; }
    }

    .gtk-card {
        position: relative;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid #dbeafe;
        background: #ffffff;
        box-shadow: 0 10px 25px rgba(30, 64, 120, .07);
    }

    .gtk-photo-frame {
        position: relative;
        padding: 1.25rem 1.25rem 0;
        filter: drop-shadow(0 8px 16px rgba(15, 23, 42, .08));
    }

    .gtk-photo-border {
        padding: 5px;
        background: linear-gradient(135deg, var(--gtk-main, #3b82f6), var(--gtk-soft, #dbeafe));
        -webkit-clip-path: url(#gtk-wavy-clip);
        clip-path: url(#gtk-wavy-clip);
    }

    .gtk-photo-wrap {
        position: relative;
        overflow: hidden;
        aspect-ratio: 1 / 1.08;
        background: #eff6ff;
        -webkit-clip-path: url(#gtk-wavy-clip);
        clip-path: url(#gtk-wavy-clip);
    }

    .gtk-badge {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        margin-bottom: .6rem;
        border-radius: 9999px;
        padding: .28rem .85rem;
        font-size: .72rem;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .12);
    }

    .gtk-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 1.15rem 1.6rem 1.85rem;
    }

    .gtk-name {
        font-size: 1.05rem;
        font-weight: 900;
        line-height: 1.35;
        color: #172554;
    }

    .gtk-focus {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        width: fit-content;
        margin-top: .6rem;
        border-radius: .6rem;
        background: #fff7ed;
        padding: .3rem .65rem;
        font-size: .7rem;
        font-weight: 700;
        color: #c2410c;
    }

    .gtk-divider {
        height: 3px;
        width: 44px;
        margin: 1.1rem 0 1rem;
        border-radius: 9999px;
        background: var(--gtk-main, #f97316);
        opacity: .75;
    }

    .gtk-desc {
        font-size: .85rem;
        line-height: 1.65rem;
        color: #475569;
    }

    .gtk-photo-wrap img {
        transition: transform 700ms cubic-bezier(.22, 1, .36, 1), filter 500ms ease;
    }

    .gtk-card:hover .gtk-photo-wrap img {
        transform: scale(1.06);
        filter: saturate(1.06);
    }

    .gtk-photo-wrap::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 2;
        pointer-events: none;
        background: linear-gradient(115deg, transparent 25%, rgba(255, 255, 255, .28) 50%, transparent 75%);
        transform: translateX(-120%);
        transition: transform 850ms ease;
    }

    .gtk-card:hover .gtk-photo-wrap::after {
        transform: translateX(120%);
    }

    .gtk-filter-btn {
        transition: all 220ms ease;
    }

    .gtk-filter-btn.is-active {
        background: linear-gradient(135deg, #1e3a8a, #245477);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(30, 58, 138, .22);
        border-color: transparent;
    }
    /* ===== CHIP HERO ===== */
    .hero-chip {
        color: rgba(255, 255, 255, .92);
        background: rgba(255, 255, 255, .15);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }

    /* ===== BINTANG BERGERAK ===== */
    @keyframes float-soft {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(8deg); }
    }

    @keyframes twinkle {
        0%, 100% { opacity: .35; transform: scale(.85) rotate(0deg); }
        50% { opacity: 1; transform: scale(1.15) rotate(20deg); }
    }

    .float-soft { animation: float-soft 4.5s ease-in-out infinite; }
    .float-soft-delay { animation: float-soft 5.5s ease-in-out 1s infinite; }
    .twinkle { display: inline-block; animation: twinkle 3.2s ease-in-out infinite; }
    .twinkle-delay { display: inline-block; animation: twinkle 3.8s ease-in-out 1.2s infinite; }

    @media (prefers-reduced-motion: reduce) {
        .float-soft, .float-soft-delay, .twinkle, .twinkle-delay { animation: none !important; }
    }
</style>

<!-- ================= NAVBAR ================= -->
<header class="sticky top-0 z-50 border-t-2 border-blue-950/90 border-b border-blue-100 bg-[#FFFDFC]/95 shadow-sm backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl flex-nowrap items-center gap-3 overflow-visible px-4 py-3 sm:gap-4 sm:px-6 lg:gap-6 lg:px-8">

        <!-- IDENTITAS SEKOLAH -->
        <a href="{{ route('landing') }}#beranda" class="group flex shrink-0 items-center gap-3">
            <span class="flex h-11 w-[92px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-white px-2 py-1.5 shadow-md ring-1 ring-blue-100 transition group-hover:rotate-1">
                <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan Hidayatullah Haqqul Yaqin" class="h-9 w-9 object-contain">
                <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="h-9 w-9 object-contain">
            </span>
            <div>
                <h1 class="text-sm font-black tracking-wide text-blue-950 sm:text-base">PAUD HAQQUL YAQIN</h1>
                <p class="mt-0.5 text-[9px] font-bold tracking-wider text-orange-500 sm:text-[10px]">BELAJAR • BERMAIN • BERTUMBUH</p>
            </div>
        </a>

        <!-- MENU NAVIGASI -->
        <div class="flex min-w-0 flex-1 items-center justify-center gap-1 overflow-visible" id="nav-container">
            <a href="{{ route('landing') }}#beranda" class="nav-menu-link rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Beranda</a>

            <div class="group relative">
                <a href="{{ route('landing') }}#tentang" class="nav-menu-link flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100">Profil</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('profil.sekolah') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Profil Sekolah</a>
                    <a href="{{ route('landing') }}#tentang" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center gap-3 rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">GTK</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ route('landing') }}#program" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Akademik</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#program" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Jadwal Pelajaran</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ route('landing') }}#kegiatan" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Kegiatan</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Program Sekolah</a>
                    <a href="{{ route('landing') }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="{{ route('landing') }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="{{ route('landing') }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Pengumuman</a>
                    <a href="{{ route('landing') }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="{{ route('landing') }}#berita" class="nav-menu-link rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Berita</a>
            <a href="{{ route('kontak') }}" class="nav-menu-link rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Kontak</a>
        </div>

        <!-- AKSI PENDAFTARAN DAN LOGIN -->
        <div class="flex shrink-0 items-center gap-2">
            @auth
                <a href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : (auth()->user()->peran === 'guru' ? route('guru.dashboard') : route('wali.dashboard')) }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:px-5 sm:text-sm" style="background: linear-gradient(135deg, #245477, #1d4ed8); box-shadow: 0 8px 18px rgba(36, 84, 119, .25);">
                    <span class="text-base">↪</span> Dashboard
                </a>
            @else
                <a href="{{ route('pendaftaran.create') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:px-5 sm:text-sm" style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 8px 18px rgba(234, 88, 12, .25);">
                    <span aria-hidden="true" style="position: relative; display: inline-flex; width: 16px; height: 16px; flex: 0 0 16px; align-items: center; justify-content: center; border-radius: 9999px; background: rgba(110, 231, 183, .28);">
                        <span style="position: absolute; width: 16px; height: 16px; border-radius: 9999px; background: rgba(110, 231, 183, .45); animation: status-pulse 1.4s ease-in-out infinite;"></span>
                        <span style="position: relative; width: 11px; height: 11px; border-radius: 9999px; background: #6ee7b7; box-shadow: 0 0 8px rgba(110, 231, 183, .95);"></span>
                    </span>
                    Daftar SPMB
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:px-5 sm:text-sm" style="background: linear-gradient(135deg, #245477, #12304a); box-shadow: 0 8px 18px rgba(18, 48, 74, .25);">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="display: block; width: 16px; height: 16px; flex: 0 0 16px;">
                        <path d="M14 5h3.5A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5H14" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" />
                        <path d="M4 12h10m0 0-3.5-3.5M14 12 10.5 15.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Masuk
                </a>
            @endauth
        </div>
    </nav>
</header>

<main>
    <!-- ================= HERO GTK ================= -->
    <section class="relative isolate min-h-[460px] w-full overflow-hidden bg-blue-900 sm:min-h-[500px]">
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img
                src="{{ asset('images/paud-haqqul-yaqin.jpg') }}"
                alt="Gedung PAUD Haqqul Yaqin"
                class="absolute inset-0 h-full w-full object-cover object-center"
                style="object-position: center 35%;">
        </div>

        <div class="absolute inset-0 z-0 bg-gradient-to-r from-blue-950/95 via-blue-900/80 to-blue-900/45"></div>
        <div class="absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-[#FFF8ED] via-[#FFF8ED]/35 to-transparent"></div>

        <div class="pointer-events-none absolute -right-20 -top-24 z-0 h-72 w-72 rounded-full border-[35px] border-orange-400/25"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-20 z-0 h-64 w-64 rounded-full bg-orange-400/20"></div>
        <div class="float-soft pointer-events-none absolute z-10 hidden sm:block" style="right: 12%; top: 22%; font-size: 2.75rem; color: #fdba74;">✦</div>
        <div class="float-soft-delay pointer-events-none absolute z-10 hidden sm:block" style="right: 22%; bottom: 28%; font-size: 1.75rem; color: rgba(255,255,255,.8);">✦</div>
        <div class="float-soft-delay pointer-events-none absolute z-10 hidden md:block" style="right: 6%; top: 55%; font-size: 1.25rem; color: #fdba74;">✦</div>

        <div class="relative z-10 mx-auto flex min-h-[460px] max-w-7xl items-center px-6 py-16 sm:min-h-[500px] lg:px-8">
            <div class="max-w-3xl">
                <div class="hero-fade-up reveal-item inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-orange-300 backdrop-blur-md">
                    <span>★</span> Guru &amp; Tenaga Kependidikan
                </div>

                <h1 class="hero-fade-up reveal-item mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl" style="animation-delay: .12s;">
                    GTK PAUD <br>
                    <span class="text-orange-400">Haqqul Yaqin</span>
                </h1>

                <p class="hero-fade-up reveal-item mt-5 text-base leading-relaxed text-blue-100 sm:text-lg" style="animation-delay: .22s;">
                    Mengenal lebih dekat para pendidik yang sabar, hangat, dan berdedikasi dalam mendampingi tumbuh kembang buah hati Anda setiap hari.
                </p>

                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90" style="animation-delay: .32s;">
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Ramah Anak
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Penuh Kasih Sayang
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span> Teladan Akhlak Mulia
                    </span>
                </div>
            </div>
        </div>

        <div class="pointer-events-none absolute bottom-0 left-0 z-20 w-full overflow-hidden leading-none">
            <svg class="block h-16 w-full" viewBox="0 0 1440 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,55 C180,100 330,15 520,52 C730,95 850,18 1060,52 C1230,82 1340,25 1440,52 L1440,100 L0,100 Z" fill="#FFF8ED" />
            </svg>
        </div>
    </section>

    <!-- ================= DAFTAR GURU & TENAGA KEPENDIDIKAN ================= -->
    <section class="relative overflow-hidden bg-[#FFF8ED] px-6 lg:px-8" style="padding-top: 5rem; padding-bottom: 6.5rem;">
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="left: 4%; top: 16%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="left: 3%; bottom: 22%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="right: 4%; top: 18%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 3.2%; bottom: 24%; font-size: 15px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-2xl text-center">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                    Tim Pendidik Kami
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Guru &amp; Tenaga Kependidikan
                </h2>
                <p class="hero-fade-up reveal-item mt-4 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .18s;">
                    Bersama para pendidik PAUD Haqqul Yaqin, setiap anak dibimbing dengan pendekatan belajar melalui bermain dan pembiasaan akhlak Islami.
                </p>

                <!-- FILTER INTERAKTIF -->
                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center justify-center gap-2.5" style="animation-delay: .24s;" role="group" aria-label="Filter GTK">
                    <button type="button" data-filter="all" class="gtk-filter-btn is-active rounded-full border border-blue-200 bg-white px-5 py-2 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Semua (3)
                    </button>
                    <button type="button" data-filter="kepala" class="gtk-filter-btn rounded-full border border-blue-200 bg-white px-5 py-2 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Kepala Sekolah (1)
                    </button>
                    <button type="button" data-filter="guru" class="gtk-filter-btn rounded-full border border-blue-200 bg-white px-5 py-2 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Guru (2)
                    </button>
                </div>
            </div>

            @php
                $daftarGtk = [
                    [
                        'foto' => 'images/gtk-1.jpg',
                        'posisi' => 'center 74%',
                        'nama' => 'Nurva Aghniatri Fadhila, S.Pd.',
                        'jabatan' => 'Kepala Sekolah',
                        'kategori' => 'kepala',
                        'badgeClass' => 'bg-blue-800 text-white',
                        'fokus' => 'Manajemen PAUD & Kurikulum',
                        'deskripsi' => 'Memimpin pengembangan program belajar, pembinaan karakter Islami, serta sinergi hangat bersama orang tua siswa.',
                    ],
                    [
                        'foto' => 'images/gtk-2.jpg',
                        'posisi' => 'center 60%',
                        'nama' => 'Miss Tata',
                        'jabatan' => 'Guru',
                        'kategori' => 'guru',
                        'badgeClass' => 'bg-orange-500 text-white',
                        'fokus' => 'Pembelajaran Kreatif & Bermain',
                        'deskripsi' => 'Mendampingi aktivitas belajar sambil bermain, kreativitas motorik, dan keceriaan anak di dalam kelas setiap hari.',
                    ],
                    [
                        'foto' => 'images/gtk-3.jpg',
                        'posisi' => 'center 60%',
                        'nama' => 'Bu Cas',
                        'jabatan' => 'Guru',
                        'kategori' => 'guru',
                        'badgeClass' => 'bg-emerald-600 text-white',
                        'fokus' => 'Pembiasaan Ibadah & Adab',
                        'deskripsi' => 'Membimbing kemandirian, sopan santun, serta pembiasaan ibadah dan nilai-nilai kebaikan dengan penuh kesabaran.',
                    ],
                ];
            @endphp

            @php
                $warnaGtk = [
                    ['utama' => '#1e40af', 'lembut' => '#bfdbfe', 'bintang' => '#3b82f6'],
                    ['utama' => '#f97316', 'lembut' => '#fed7aa', 'bintang' => '#fb923c'],
                    ['utama' => '#059669', 'lembut' => '#a7f3d0', 'bintang' => '#10b981'],
                ];
            @endphp

            <!-- DEFINISI CLIP BINGKAI GELOMBANG -->
            <svg width="0" height="0" style="position: absolute; pointer-events: none;" aria-hidden="true">
                <defs>
                    <clipPath id="gtk-wavy-clip" clipPathUnits="objectBoundingBox">
                        <path d="M 0.08,0.03 C 0.18,0.03 0.22,0.00 0.32,0.00 C 0.42,0.00 0.46,0.045 0.55,0.045 C 0.64,0.045 0.68,0.005 0.77,0.005 C 0.84,0.005 0.87,0.03 0.92,0.03 C 0.97,0.03 1.00,0.06 1.00,0.11 L 1.00,0.89 C 1.00,0.94 0.97,0.97 0.92,0.97 C 0.84,0.97 0.80,1.00 0.70,1.00 C 0.60,1.00 0.55,0.955 0.45,0.955 C 0.35,0.955 0.30,1.00 0.21,1.00 C 0.14,1.00 0.12,0.97 0.08,0.97 C 0.03,0.97 0.00,0.94 0.00,0.89 L 0.00,0.11 C 0.00,0.06 0.03,0.03 0.08,0.03 Z" />
                    </clipPath>
                </defs>
            </svg>

            <div class="gtk-grid" id="gtk-grid">
                @foreach ($daftarGtk as $index => $gtk)
                    @php $warna = $warnaGtk[$index % count($warnaGtk)]; @endphp
                    <article
                        data-category="{{ $gtk['kategori'] }}"
                        class="gtk-item hero-fade-up reveal-item gtk-card"
                        style="animation-delay: {{ 0.12 + ($index * 0.12) }}s; --gtk-main: {{ $warna['utama'] }}; --gtk-soft: {{ $warna['lembut'] }};">

                        <!-- AKSEN BINTANG SUDUT -->
                        <span class="twinkle pointer-events-none" style="position: absolute; right: 16px; top: 12px; font-size: 14px; color: {{ $warna['bintang'] }}; z-index: 4;">✦</span>

                        <!-- FOTO DENGAN BINGKAI GELOMBANG UTUH -->
                        <div class="gtk-photo-frame">
                            <div class="gtk-photo-border">
                                <div class="gtk-photo-wrap">
                                    <img
                                        src="{{ asset($gtk['foto']) }}"
                                        alt="{{ $gtk['nama'] }} - {{ $gtk['jabatan'] }}"
                                        style="width: 100%; height: 100%; object-fit: cover; object-position: {{ $gtk['posisi'] }};">
                                </div>
                            </div>
                        </div>

                        <!-- KETERANGAN -->
                        <div class="gtk-body">
                            <span class="gtk-badge {{ $gtk['badgeClass'] }}">{{ $gtk['jabatan'] }}</span>

                            <h3 class="gtk-name">{{ $gtk['nama'] }}</h3>

                            <p class="gtk-focus">
                                <span style="width: 6px; height: 6px; border-radius: 9999px; background: {{ $warna['utama'] }};"></span>
                                {{ $gtk['fokus'] }}
                            </p>

                            <div class="gtk-divider"></div>

                            <p class="gtk-desc">
                                {{ $gtk['deskripsi'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= CTA SECTION ================= -->
    <section class="relative overflow-hidden bg-white px-6 lg:px-8" style="padding-top: 5.5rem; padding-bottom: 5.5rem;">
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="left: 4.5%; top: 34%; font-size: 17px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="right: 4.5%; top: 32%; font-size: 18px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-5xl">
            <div class="hero-fade-up reveal-item flex flex-col items-center justify-between gap-6 rounded-3xl border border-orange-200 bg-gradient-to-r from-[#FFF8ED] via-white to-blue-50/70 text-center shadow-md sm:flex-row sm:text-left" style="padding: 2.5rem 2.75rem; gap: 2rem;">
                <div class="max-w-xl">
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Kunjungi Sekolah Kami</span>
                    <h3 class="mt-2 text-xl font-black text-blue-950 sm:text-2xl">Ingin Berkenalan Langsung dengan Para Guru?</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Hubungi kami atau daftarkan buah hati Anda untuk merasakan suasana belajar yang hangat dan penuh kasih sayang di PAUD Haqqul Yaqin.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('kontak') }}" class="rounded-full border border-blue-200 bg-white px-5 py-3 text-xs font-extrabold text-blue-950 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 sm:text-sm">
                        Hubungi Kami
                    </a>
                    <a href="{{ route('pendaftaran.create') }}" class="rounded-full px-6 py-3 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:text-sm" style="background: linear-gradient(135deg, #f97316, #ea580c);">
                        Daftar SPMB →
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="m-0 bg-blue-950 px-6 py-12 text-blue-200 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-col items-center justify-between gap-4 border-b border-white/15 pb-8 sm:flex-row">
            <div>
                <h3 class="text-lg font-black text-white">PAUD HAQQUL YAQIN</h3>
                <p class="mt-1 text-xs font-semibold tracking-wider text-orange-300">BELAJAR • BERMAIN • BERTUMBUH</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-5 text-xs font-bold text-blue-100">
                <a href="{{ route('profil.sekolah') }}" class="transition hover:text-orange-300">Profil Sekolah</a>
                <a href="{{ route('profil.visi-misi') }}" class="transition hover:text-orange-300">Visi &amp; Misi</a>
                <a href="{{ route('profil.gtk') }}" class="transition hover:text-orange-300">GTK</a>
                <a href="{{ route('akademik.kurikulum') }}" class="transition hover:text-orange-300">Kurikulum</a>
                <a href="{{ route('kontak') }}" class="transition hover:text-orange-300">Kontak</a>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-3 pt-6 text-center text-xs text-blue-300 sm:flex-row">
            <p>&copy; {{ date('Y') }} PAUD Haqqul Yaqin. All rights reserved.</p>
            <p class="font-medium text-blue-200">Belajar • Bermain • Bertumbuh</p>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const revealItems = document.querySelectorAll('.reveal-item');
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });

        revealItems.forEach((item) => revealObserver.observe(item));

        const filterBtns = document.querySelectorAll('.gtk-filter-btn');
        const gtkItems = document.querySelectorAll('.gtk-item');

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                filterBtns.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                gtkItems.forEach((card) => {
                    const match = filter === 'all' || card.dataset.category === filter;
                    card.style.display = match ? '' : 'none';
                });
            });
        });
    });
</script>

@endsection
