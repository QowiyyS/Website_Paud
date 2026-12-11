@extends('layouts.app')

@section('title', 'Visi & Misi | PAUD Haqqul Yaqin')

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

    .visi-box {
        transition: transform 400ms cubic-bezier(.22, 1, .36, 1), box-shadow 400ms ease;
    }

    .visi-box:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 50px rgba(30, 64, 120, .10);
    }

    .misi-card {
        transition: transform 400ms cubic-bezier(.22, 1, .36, 1), box-shadow 400ms ease, border-color 300ms ease;
    }

    .misi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 22px 44px rgba(30, 64, 120, .10);
        border-color: rgba(251, 146, 60, .6);
    }

    .misi-card .misi-badge {
        transition: transform 350ms cubic-bezier(.22, 1, .36, 1);
    }

    .misi-card:hover .misi-badge {
        transform: scale(1.08) rotate(-4deg);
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
    /* ===== DEKORASI KARTU MISI ===== */
    .misi-deco-circle {
        position: absolute;
        right: -38px;
        top: -38px;
        width: 120px;
        height: 120px;
        border-radius: 9999px;
        opacity: .55;
        transition: transform 600ms cubic-bezier(.22, 1, .36, 1);
        pointer-events: none;
    }

    .misi-card:hover .misi-deco-circle {
        transform: scale(1.25);
    }

    .misi-deco-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        width: 100%;
        height: 28px;
        display: block;
        opacity: .55;
        pointer-events: none;
    }

    .misi-card > .misi-content {
        position: relative;
        z-index: 2;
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
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center gap-3 rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">GTK</a>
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
    <!-- ================= HERO VISI & MISI ================= -->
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
                    <span>★</span> Arah &amp; Tujuan Pendidikan
                </div>

                <h1 class="hero-fade-up reveal-item mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl" style="animation-delay: .12s;">
                    Visi &amp; Misi <br>
                    <span class="text-orange-400">PAUD Haqqul Yaqin</span>
                </h1>

                <p class="hero-fade-up reveal-item mt-5 text-base leading-relaxed text-blue-100 sm:text-lg" style="animation-delay: .22s;">
                    Landasan cita-cita dan langkah nyata kami dalam membentuk generasi anak usia dini yang cerdas, berakhlak mulia, religius, dan berprofil Pelajar Pancasila.
                </p>

                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90" style="animation-delay: .32s;">
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Religius &amp; Qur'ani
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Berakhlakul Karimah
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span> Profil Pelajar Pancasila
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

    <!-- ================= VISI SECTION ================= -->
    <section class="relative overflow-hidden bg-[#FFF8ED] px-6 lg:px-8" style="padding-top: 5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="left: 6%; top: 26%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none lg:block" style="left: 4%; bottom: 24%; font-size: 13px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none lg:block" style="right: 6%; top: 24%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 4.5%; bottom: 26%; font-size: 15px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-4xl">
            <div class="hero-fade-up reveal-item visi-box relative overflow-hidden rounded-[2rem] border border-orange-200 bg-white px-8 py-12 text-center shadow-xl shadow-blue-950/5 sm:px-14 sm:py-16">
                <div class="pointer-events-none absolute -left-10 -top-10 h-32 w-32 rounded-full bg-orange-100/60"></div>
                <div class="pointer-events-none absolute -bottom-10 -right-10 h-36 w-36 rounded-full bg-blue-100/50"></div>

                <span class="twinkle pointer-events-none absolute" style="left: 9%; top: 22%; font-size: 22px; color: #fb923c;">✦</span>
                <span class="twinkle-delay pointer-events-none absolute" style="right: 10%; top: 18%; font-size: 16px; color: #3b82f6;">✦</span>
                <span class="twinkle-delay pointer-events-none absolute" style="left: 14%; bottom: 18%; font-size: 13px; color: #3b82f6;">✦</span>
                <span class="twinkle pointer-events-none absolute" style="right: 13%; bottom: 22%; font-size: 20px; color: #fb923c;">✦</span>

                <div class="relative z-10">
                    <span class="inline-block rounded-full bg-orange-100 px-5 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                        Visi Sekolah
                    </span>

                    <blockquote class="mx-auto mt-7 max-w-3xl text-2xl font-black leading-snug text-blue-950 sm:text-3xl lg:text-4xl">
                        &ldquo;Terwujudnya anak didik yang profesional, religius, dan berprofil Pelajar Pancasila&rdquo;
                    </blockquote>

                    <div class="mx-auto mt-8 h-1.5 w-24 rounded-full bg-gradient-to-r from-orange-400 to-blue-700"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= MISI SECTION ================= -->
    <section class="relative overflow-hidden bg-white px-6 lg:px-8" style="padding-top: 5.5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="left: 3.5%; top: 18%; font-size: 18px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="left: 2.5%; bottom: 26%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="right: 3.5%; top: 22%; font-size: 19px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.8%; bottom: 24%; font-size: 14px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-2xl text-center">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-blue-50 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-blue-700">
                    Misi Sekolah
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Langkah Nyata Mewujudkan Visi
                </h2>
                <p class="hero-fade-up reveal-item mt-4 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .18s;">
                    Empat misi utama yang menjadi pedoman pembelajaran, pembiasaan harian, dan pendampingan tumbuh kembang anak di PAUD Haqqul Yaqin.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:gap-8" style="margin-top: 3.5rem;">
                <div class="hero-fade-up reveal-item misi-card relative overflow-hidden rounded-3xl border border-blue-100 bg-[#FFFDFC] shadow-md shadow-blue-950/5" style="animation-delay: .12s;">
                    <span class="misi-deco-circle" style="background: #fed7aa;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 26px; top: 20px; font-size: 18px; color: #fb923c; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 62px; top: 52px; font-size: 11px; color: #fb923c; z-index: 3;">✦</span>
                    <svg class="misi-deco-wave" viewBox="0 0 400 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,14 C60,26 120,2 200,14 C280,26 340,4 400,14 L400,26 L0,26 Z" fill="#fed7aa" /></svg>
                    <div class="misi-content flex items-start gap-5" style="padding: 2rem 2rem 2.4rem;">
                    <span class="misi-badge flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-orange-500 text-lg font-black text-white shadow-md shadow-orange-500/25" style="width: 52px; height: 52px;">
                        1
                    </span>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">Misi Pertama</span>
                        <h3 class="mt-1 text-lg font-black text-blue-950">Cerdas, Alim, &amp; Faqih</h3>
                        <p class="mt-2.5 text-sm leading-7 text-slate-600">
                            Menumbuhkan anak yang cerdas, alim, faqih, dan berprofil Pancasila.
                        </p>
                    </div>
                </div>
                    </div>

                <div class="hero-fade-up reveal-item misi-card relative overflow-hidden rounded-3xl border border-blue-100 bg-[#FFFDFC] shadow-md shadow-blue-950/5" style="animation-delay: .2s;">
                    <span class="misi-deco-circle" style="background: #bfdbfe;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 26px; top: 20px; font-size: 18px; color: #3b82f6; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 62px; top: 52px; font-size: 11px; color: #3b82f6; z-index: 3;">✦</span>
                    <svg class="misi-deco-wave" viewBox="0 0 400 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,14 C60,26 120,2 200,14 C280,26 340,4 400,14 L400,26 L0,26 Z" fill="#bfdbfe" /></svg>
                    <div class="misi-content flex items-start gap-5" style="padding: 2rem 2rem 2.4rem;">
                    <span class="misi-badge flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-blue-700 text-lg font-black text-white shadow-md shadow-blue-700/25" style="width: 52px; height: 52px;">
                        2
                    </span>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-blue-700">Misi Kedua</span>
                        <h3 class="mt-1 text-lg font-black text-blue-950">Berakhlakul Karimah</h3>
                        <p class="mt-2.5 text-sm leading-7 text-slate-600">
                            Menumbuhkan karakter anak yang berakhlakul karimah.
                        </p>
                    </div>
                </div>
                    </div>

                <div class="hero-fade-up reveal-item misi-card relative overflow-hidden rounded-3xl border border-blue-100 bg-[#FFFDFC] shadow-md shadow-blue-950/5" style="animation-delay: .28s;">
                    <span class="misi-deco-circle" style="background: #a7f3d0;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 26px; top: 20px; font-size: 18px; color: #10b981; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 62px; top: 52px; font-size: 11px; color: #10b981; z-index: 3;">✦</span>
                    <svg class="misi-deco-wave" viewBox="0 0 400 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,14 C60,26 120,2 200,14 C280,26 340,4 400,14 L400,26 L0,26 Z" fill="#a7f3d0" /></svg>
                    <div class="misi-content flex items-start gap-5" style="padding: 2rem 2rem 2.4rem;">
                    <span class="misi-badge flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-lg font-black text-white shadow-md shadow-emerald-600/25" style="width: 52px; height: 52px;">
                        3
                    </span>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-600">Misi Ketiga</span>
                        <h3 class="mt-1 text-lg font-black text-blue-950">Mandiri, Kreatif, &amp; Inovatif</h3>
                        <p class="mt-2.5 text-sm leading-7 text-slate-600">
                            Menumbuhkan anak mandiri, kreatif, inovatif, dan berprofil Pelajar Pancasila.
                        </p>
                    </div>
                </div>
                    </div>

                <div class="hero-fade-up reveal-item misi-card relative overflow-hidden rounded-3xl border border-blue-100 bg-[#FFFDFC] shadow-md shadow-blue-950/5" style="animation-delay: .36s;">
                    <span class="misi-deco-circle" style="background: #fde68a;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 26px; top: 20px; font-size: 18px; color: #f59e0b; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 62px; top: 52px; font-size: 11px; color: #f59e0b; z-index: 3;">✦</span>
                    <svg class="misi-deco-wave" viewBox="0 0 400 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,14 C60,26 120,2 200,14 C280,26 340,4 400,14 L400,26 L0,26 Z" fill="#fde68a" /></svg>
                    <div class="misi-content flex items-start gap-5" style="padding: 2rem 2rem 2.4rem;">
                    <span class="misi-badge flex h-13 w-13 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-lg font-black text-white shadow-md shadow-amber-500/25" style="width: 52px; height: 52px;">
                        4
                    </span>
                    <div>
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-600">Misi Keempat</span>
                        <h3 class="mt-1 text-lg font-black text-blue-950">Pembiasaan Ibadah &amp; Qur'ani</h3>
                        <p class="mt-2.5 text-sm leading-7 text-slate-600">
                            Membiasakan anak beribadah serta mengamalkan Al-Qur'an dan Al-Hadist sejak dini.
                        </p>
                    </div>
                </div>
                    </div>
            </div>

            <!-- NAVIGASI TERKAIT -->
            <div class="hero-fade-up reveal-item mt-16 flex flex-col items-center justify-between gap-6 rounded-3xl border border-blue-100 bg-[#FFF8ED] p-8 text-center sm:flex-row sm:p-10 sm:text-left" style="animation-delay: .2s;">
                <div class="max-w-xl">
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Jelajahi Lebih Lanjut</span>
                    <h3 class="mt-2 text-xl font-black text-blue-950">Kenali Profil Sekolah &amp; Tim Pendidik Kami</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Lihat informasi legalitas lembaga serta para guru yang mendampingi anak-anak setiap hari.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('profil.sekolah') }}" class="rounded-full border border-blue-200 bg-white px-5 py-3 text-xs font-extrabold text-blue-950 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 sm:text-sm">
                        Profil Sekolah
                    </a>
                    <a href="{{ route('profil.gtk') }}" class="rounded-full px-6 py-3 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:text-sm" style="background: linear-gradient(135deg, #245477, #12304a);">
                        Lihat GTK →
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
    });
</script>

@endsection
