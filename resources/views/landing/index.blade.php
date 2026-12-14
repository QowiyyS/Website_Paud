@extends('layouts.app')

@section('title', 'Beranda | PAUD Haqqul Yaqin')

@section('content')

<style>
    @keyframes status-pulse {
        0%, 100% { transform: scale(.7); opacity: .3; }
        50% { transform: scale(1.65); opacity: .95; }
    }

    @keyframes hero-fade-up {
        from { opacity: 0; transform: translateY(34px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-fade-up {
        opacity: 0;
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

    @keyframes float-soft {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(4deg); }
    }

    .float-soft {
        animation: float-soft 4.5s ease-in-out infinite;
    }

    .about-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .about-feature-photo {
        aspect-ratio: 1.55 / 1;
        height: auto !important;
    }

    @media (max-width: 767px) {
        .about-feature-grid {
            grid-template-columns: 1fr;
        }
    }

    .float-soft-delay {
        animation: float-soft 5.5s ease-in-out 1s infinite;
    }

    @keyframes twinkle-soft {
        0%, 100% { opacity: .32; transform: scale(.85) rotate(0deg); }
        50% { opacity: .95; transform: scale(1.16) rotate(18deg); }
    }

    .twinkle-soft {
        display: inline-block;
        animation: twinkle-soft 3.4s ease-in-out infinite;
    }

    .twinkle-soft-delay {
        display: inline-block;
        animation: twinkle-soft 4.1s ease-in-out 1.3s infinite;
    }

    .hero-fade-up.is-visible {
        animation: hero-fade-up 1.15s cubic-bezier(.22, 1, .36, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-fade-up,
        .hero-fade-up.is-visible {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }

    /* INTERAKSI CARD TENTANG KAMI */
    .about-feature-card {
        position: relative;
        border: 1px solid rgba(226, 232, 240, .8);
        transition:
            transform 500ms cubic-bezier(.22, 1, .36, 1),
            box-shadow 500ms ease,
            border-color 400ms ease;
        will-change: transform;
    }

    /* EFEK CARD TERANGKAT */
    .about-feature-card:hover,
    .about-feature-card:focus-within {
        transform: translateY(-12px);
        box-shadow:
            0 24px 50px rgba(30, 64, 120, .16),
            0 8px 20px rgba(37, 99, 235, .10);
        border-color: rgba(96, 165, 250, .55);
    }

    /* AREA FOTO */
    .about-feature-photo {
        position: relative;
        overflow: hidden;
    }

    /* FOTO MEMBESAR */
    .about-feature-photo img {
        display: block;
        transition:
            transform 800ms cubic-bezier(.22, 1, .36, 1),
            filter 600ms ease;
    }

    .about-feature-card:hover .about-feature-photo img,
    .about-feature-card:focus-within .about-feature-photo img {
        transform: scale(1.12);
        filter: brightness(1.08) saturate(1.12);
    }

    /* EFEK CAHAYA MENYAPU FOTO */
    .about-feature-photo::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 3;
        pointer-events: none;
        background: linear-gradient(
            115deg,
            transparent 25%,
            rgba(255, 255, 255, .35) 50%,
            transparent 75%
        );
        transform: translateX(-120%);
        transition: transform 900ms ease;
    }

    .about-feature-card:hover .about-feature-photo::after,
    .about-feature-card:focus-within .about-feature-photo::after {
        transform: translateX(120%);
    }

    /* JUDUL */
    .about-feature-card h3 {
        transition:
            color 350ms ease,
            transform 350ms ease;
    }

    .about-feature-card:hover h3,
    .about-feature-card:focus-within h3 {
        color: #2563eb;
        transform: translateX(4px);
    }

    /* DESKRIPSI */
    .about-feature-card p {
        transition:
            color 350ms ease,
            transform 350ms ease;
    }

    .about-feature-card:hover p,
    .about-feature-card:focus-within p {
        color: #334155;
        transform: translateX(3px);
    }

    /* LABEL FOTO */
    .about-feature-card span {
        transition:
            transform 350ms ease,
            box-shadow 350ms ease;
    }

    .about-feature-card:hover span,
    .about-feature-card:focus-within span {
        transform: translateY(-3px);
        box-shadow: 0 5px 16px rgba(15, 23, 42, .15);
    }

    /* REDUCE MOTION */
    @media (prefers-reduced-motion: reduce) {
        .about-feature-card,
        .about-feature-photo img,
        .about-feature-photo::after,
        .about-feature-card h3,
        .about-feature-card p,
        .about-feature-card span {
            transition: none !important;
            animation: none !important;
        }

        .about-feature-card:hover,
        .about-feature-card:focus-within {
            transform: none;
        }
    }



/* PROGRAM PENDIDIKAN */
.program-grid {
    align-items: stretch;
    margin-top: 30px !important;
}

.program-card {
    min-width: 0;
    box-shadow: 0 5px 20px rgba(30, 64, 120, .045);
    transition:
        transform 450ms cubic-bezier(.22, 1, .36, 1),
        box-shadow 450ms ease,
        border-color 450ms ease;
}

.program-card:hover,
.program-card:focus-within {
    transform: translateY(-7px);
    box-shadow: 0 18px 38px rgba(30, 64, 120, .11);
}

/* FOTO SERAGAM */
.program-image {
    width: 100%;
    aspect-ratio: 16 / 9;
}

.program-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 750ms cubic-bezier(.22, 1, .36, 1);
}

.program-card:hover .program-image img,
.program-card:focus-within .program-image img {
    transform: scale(1.045);
}

/* MOBILE */
@media (max-width: 767px) {
    .program-grid {
        gap: 1.5rem;
    }

    .program-image {
        aspect-ratio: 16 / 10;
    }
}

/* AKSESIBILITAS */
@media (prefers-reduced-motion: reduce) {
    .program-card,
    .program-image img {
        transition: none !important;
    }

    .program-card:hover,
    .program-card:focus-within {
        transform: none;
    }
}




</style>

<!-- ================= NAVBAR ================= -->
<header class="sticky top-0 z-50 border-t-2 border-blue-950/90 border-b border-blue-100 bg-[#FFFDFC]/95 shadow-sm backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl flex-nowrap items-center gap-3 overflow-visible px-4 py-3 sm:gap-4 sm:px-6 lg:gap-6 lg:px-8">

        <!-- IDENTITAS SEKOLAH -->
        <a href="#beranda" class="group flex shrink-0 items-center gap-3">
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
            <a href="#beranda" class="nav-menu-link rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100">Beranda</a>

            <div class="group relative">
                <a href="#tentang" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Profil</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('profil.sekolah') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Profil Sekolah</a>
                    <a href="#tentang" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">GTK</a>
                </div>
            </div>

            <div class="group relative">
                <a href="#program" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Akademik</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="#program" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Jadwal Pelajaran</a>
                </div>
            </div>

            <div class="group relative">
                <a href="#kegiatan" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Kegiatan</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Program Sekolah</a>
                    <a href="#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Pengumuman</a>
                    <a href="#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="#berita" class="nav-menu-link rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Berita</a>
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


    <!-- ================= HERO SECTION ================= -->
    <section
    id="beranda"
    class="relative isolate min-h-[680px] w-full overflow-hidden bg-blue-900 scroll-mt-24 sm:min-h-[650px]"
    style="margin-bottom: -20px;">

        <!-- FOTO HERO SLIDESHOW -->
        <div id="hero-slider" class="absolute inset-0 z-0 overflow-hidden">

            <!-- FOTO 1: GEDUNG PAUD -->
            <img
                src="{{ asset('images/paud-haqqul-yaqin.jpg') }}"
                alt="Gedung PAUD Haqqul Yaqin"
                class="hero-slide absolute inset-0 h-full w-full object-cover object-center opacity-100 transition-opacity duration-1000" style="object-position: center 35%;">

            <!-- FOTO 2: KEGIATAN PAUD -->
            <img
                src="{{ asset('images/famget.jpg') }}"
                alt="Kegiatan PAUD Haqqul Yaqin"
                class="hero-slide absolute inset-0 h-full w-full object-cover object-center opacity-0 transition-opacity duration-1000" style="object-position: center 50%;">

            <!-- INDIKATOR SLIDER -->
            <div class="absolute bottom-32 right-8 z-20 flex gap-2 sm:bottom-35 sm:right-12">

                <span class="hero-indicator h-2.5 w-7 rounded-full bg-orange-400 transition-all duration-500"></span>

                <span class="hero-indicator h-2.5 w-2.5 rounded-full bg-white/70 transition-all duration-500"></span>

            </div>

        </div>

        <!-- OVERLAY FOTO -->
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-blue-950/90 via-blue-900/55 to-blue-900/15"></div>

        <!-- DEKORASI LINGKARAN -->
        <div class="pointer-events-none absolute -right-20 -top-24 z-0 h-72 w-72 rounded-full border-[35px] border-orange-400/30"></div>

        <div class="pointer-events-none absolute -bottom-24 -left-20 z-0 h-64 w-64 rounded-full bg-orange-400/20"></div>

        <!-- ORNAMEN -->
        <div class="float-soft pointer-events-none absolute right-[12%] top-24 z-10 hidden text-5xl text-orange-300 sm:block">
            ✦
        </div>

        <div class="float-soft-delay pointer-events-none absolute bottom-32 right-[8%] z-10 hidden text-3xl text-white/80 sm:block">
            ✧
        </div>

        <div class="float-soft-delay pointer-events-none absolute left-[45%] top-20 z-10 hidden text-2xl text-orange-300 sm:block">
            ✦
        </div>


        <!-- KONTEN HERO -->
        <div class="relative z-10 mx-auto flex min-h-[680px] max-w-7xl items-center px-6 py-20 sm:min-h-[650px] lg:px-8">

            <div class="max-w-3xl" style="transform: translateY(-40px);">

                <!-- LABEL -->
                <div class="hero-fade-up scroll-replay is-visible inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/15 px-5 py-2.5 shadow-lg backdrop-blur-md">

                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-orange-400 text-sm text-white">
                        ✦
                    </span>

                    <span class="text-sm font-bold tracking-wide text-white">
                        Selamat Datang di PAUD Haqqul Yaqin
                    </span>

                </div>


                <!-- JUDUL -->
                <h2 class="hero-fade-up scroll-replay is-visible mt-7 text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl" style="animation-delay: .2s;">

                    Tempat Kecil untuk

                    <span class="mt-1 block">
                        <span class="relative inline-block text-orange-400">
                            Mimpi Besar!
                            <span class="absolute -bottom-2 left-0 h-2 w-full rounded-full bg-orange-400/50"></span>
                        </span>
                    </span>

                    <span class="mt-2 block">
                        Si Kecil Bertumbuh.
                    </span>

                </h2>


                <!-- DESKRIPSI -->
                <p class="hero-fade-up scroll-replay is-visible mt-6 max-w-2xl text-base leading-8 text-blue-50 sm:text-lg" style="animation-delay: .4s;">
                    Setiap anak memiliki potensi dan keistimewaan.

                    Mari tumbuh, belajar, bermain, dan mengenal dunia
                    bersama PAUD Haqqul Yaqin dalam suasana belajar
                    yang menyenangkan.
                </p>

                <div class="hero-fade-up scroll-replay is-visible mt-8 flex flex-wrap gap-3" style="animation-delay: .6s;">
                    <a href="#pendaftaran" class="group inline-flex items-center gap-2 rounded-full bg-orange-500 px-6 py-3.5 text-sm font-black text-white shadow-lg shadow-orange-950/25 transition hover:-translate-y-1 hover:bg-orange-400 hover:shadow-xl">
                        Daftar Sekarang
                        <span class="transition group-hover:translate-x-1">→</span>
                    </a>
                    <a href="#program" class="inline-flex items-center rounded-full border border-white/60 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition hover:-translate-y-1 hover:bg-white hover:text-blue-950">
                        Lihat Program
                    </a>
                </div>


            </div>

        </div>



        <!-- PEMBATAS GELOMBANG HERO -->
        <div class="pointer-events-none absolute bottom-0 left-1/2 z-20 w-screen max-w-none -translate-x-1/2 overflow-hidden leading-none">

            <svg
                class="block h-24 w-full sm:h-28 md:h-32"
                style="transform: translateY(1px);"
                viewBox="0 0 1440 150"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg">

                <path
                    d="M0 65
                    C180 65 220 145 430 125
                    C650 105 700 20 930 25
                    C1150 30 1240 75 1440 55
                    L1440 150
                    L0 150
                    Z"
                    fill="#FFF8ED" />

            </svg>

        </div>


    </section>


    <!-- ================= TENTANG KAMI ================= -->
    <section id="tentang"
    class="relative overflow-hidden bg-[#FFF8ED] px-6 pt-2 lg:pt-4 scroll-mt-24"
    style="padding-bottom: 150px;">

        <!-- DEKORASI BACKGROUND -->
        <div class="pointer-events-none absolute -left-20 top-20 h-56 w-56 rounded-full bg-blue-200/40"></div>

        <div class="pointer-events-none absolute -right-16 bottom-10 h-48 w-48 rounded-full bg-orange-200/50"></div>

        <!-- AKSEN KECIL SAMPING -->
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="left: 4.5%; top: 14%; font-size: 20px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 3%; top: 58%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle-soft pointer-events-none absolute hidden select-none lg:block" style="right: 5%; top: 16%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 3.5%; top: 62%; font-size: 15px; color: #fb923c;">✦</span>

        <div class="relative z-10 mx-auto max-w-7xl">

            <!-- JUDUL SECTION -->
            <div class="mx-auto max-w-3xl text-center">

                <h2 class="hero-fade-up scroll-replay mt-2 text-3xl font-extrabold leading-tight text-blue-950 sm:text-4xl">
                    Setiap Anak Berhak Mendapatkan Awal yang Baik
                </h2>

                <p class="hero-fade-up scroll-replay mt-4 leading-8 text-slate-600" style="animation-delay: .2s;">
                    PAUD Haqqul Yaqin merupakan lembaga pendidikan
                    anak usia dini yang menyediakan program Kelompok
                    Bermain dan Taman Kanak-Kanak. Kami menghadirkan
                    lingkungan belajar yang menyenangkan untuk mendukung
                    proses tumbuh kembang setiap anak.
                </p>

            </div>


            <!-- KARTU KEUNGGULAN -->
            <div class="about-feature-grid mt-10">

                <!-- KARTU 1: PENUH KEPEDULIAN -->
                <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: .1s;">
                <div class="about-feature-card group flex h-full w-full flex-col overflow-hidden rounded-[2rem] bg-white shadow-md" tabindex="0">

                    <!-- FOTO -->
                    <div class="about-feature-photo relative overflow-hidden bg-blue-100">

                        <img
                            src="{{ asset('images/penuh_kepedulian.jpg') }}"
                            alt="Kegiatan anak-anak bersama pendamping PAUD"
                            class="h-full w-full object-cover">

                        <!-- EFEK BUBBLE DEKORATIF -->
                        <div class="pointer-events-none absolute -left-8 -top-8 z-[1] h-28 w-28 rounded-full bg-orange-200/35"></div>

                        <div class="pointer-events-none absolute -right-8 -top-8 z-[1] h-24 w-24 rounded-full bg-sky-200/30"></div>

                        <div class="pointer-events-none absolute right-14 top-20 z-[1] h-9 w-9 rounded-full bg-yellow-200/25 blur-sm"></div>


                        <div class="absolute inset-0 bg-gradient-to-t from-blue-950/65 via-blue-950/5 to-transparent transition duration-500 group-hover:from-blue-950/45 group-focus:from-blue-950/45"></div>

                        <span class="absolute bottom-4 left-5 rounded-full bg-white/90 px-4 py-2 text-xs font-extrabold text-blue-800 transition duration-300 group-hover:bg-blue-600 group-hover:text-white group-focus:bg-blue-600 group-focus:text-white">
                            Penuh Kepedulian
                        </span>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="min-h-[176px] p-6 sm:min-h-[184px]">

                        <h3 class="text-lg font-extrabold leading-tight text-blue-950 sm:text-xl">
                            Penuh Kepedulian
                        </h3>

                        <p class="mt-2 text-xs leading-6 text-slate-600 sm:text-sm sm:leading-7">
                            Menghargai setiap anak sebagai individu yang unik
                            dengan potensi masing-masing, serta menciptakan
                            lingkungan yang penuh perhatian dan kasih sayang.
                        </p>



                    </div>

                </div>
                </div>


                <!-- KARTU 2: BELAJAR MENYENANGKAN -->
                <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: .22s;">
                <div class="about-feature-card group flex h-full w-full flex-col overflow-hidden rounded-[2rem] bg-white shadow-md" tabindex="0">

                    <!-- FOTO -->
                    <div class="about-feature-photo relative overflow-hidden bg-orange-100">

                        <img
                            src="{{ asset('images/belajar_menyenangkan.jpg') }}"
                            alt="Anak-anak mengikuti permainan edukatif"
                            class="h-full w-full object-cover">

                        <!-- EFEK BUBBLE DEKORATIF -->
                        <div class="pointer-events-none absolute -left-8 -top-8 z-[1] h-28 w-28 rounded-full bg-orange-200/35"></div>

                        <div class="pointer-events-none absolute -right-8 -top-8 z-[1] h-24 w-24 rounded-full bg-sky-200/30"></div>

                        <div class="pointer-events-none absolute right-14 top-20 z-[1] h-9 w-9 rounded-full bg-yellow-200/25 blur-sm"></div>


                        <div class="absolute inset-0 bg-gradient-to-t from-blue-950/65 via-blue-950/5 to-transparent transition duration-500 group-hover:from-blue-950/45 group-focus:from-blue-950/45"></div>

                        <span class="absolute bottom-4 left-5 rounded-full bg-white/90 px-4 py-2 text-xs font-extrabold text-orange-700 transition duration-300 group-hover:bg-orange-500 group-hover:text-white group-focus:bg-orange-500 group-focus:text-white">
                            Belajar Menyenangkan
                        </span>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="min-h-[176px] p-6 sm:min-h-[184px]">

                        <h3 class="text-lg font-extrabold leading-tight text-blue-950 sm:text-xl">
                            Belajar Menyenangkan
                        </h3>

                        <p class="mt-2 text-xs leading-6 text-slate-600 sm:text-sm sm:leading-7">
                            Memberikan ruang bagi anak untuk mengenal,
                            bermain, bereksplorasi, dan memperoleh pengalaman
                            belajar yang menyenangkan.
                        </p>



                    </div>

                </div>
                </div>
                <!-- KARTU 3: MENDUKUNG POTENSI -->
                <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: .34s;">
                <div class="about-feature-card group flex h-full w-full flex-col overflow-hidden rounded-[2rem] bg-white shadow-md" tabindex="0">

                    <!-- FOTO -->
                    <div class="about-feature-photo relative overflow-hidden bg-blue-100">

                        <img
                            src="{{ asset('images/mendukung_potensi.jpg') }}"
                            alt="Kegiatan untuk mendukung potensi anak"
                            class="h-full w-full object-cover">

                        <!-- EFEK BUBBLE DEKORATIF -->
                        <div class="pointer-events-none absolute -left-8 -top-8 z-[1] h-28 w-28 rounded-full bg-orange-200/35"></div>

                        <div class="pointer-events-none absolute -right-8 -top-8 z-[1] h-24 w-24 rounded-full bg-sky-200/30"></div>

                        <div class="pointer-events-none absolute right-14 top-20 z-[1] h-9 w-9 rounded-full bg-yellow-200/25 blur-sm"></div>


                        <div class="absolute inset-0 bg-gradient-to-t from-blue-950/65 via-blue-950/5 to-transparent transition duration-500 group-hover:from-blue-950/45 group-focus:from-blue-950/45"></div>

                        <span class="absolute bottom-4 left-5 rounded-full bg-white/90 px-4 py-2 text-xs font-extrabold text-blue-800 transition duration-300 group-hover:bg-blue-600 group-hover:text-white group-focus:bg-blue-600 group-focus:text-white">
                            Mendukung Potensi
                        </span>



                    </div>

                    <!-- DESKRIPSI -->
                    <div class="min-h-[176px] p-6 sm:min-h-[184px]">

                        <h3 class="text-lg font-extrabold leading-tight text-blue-950 sm:text-xl">
                            Mendukung Potensi
                        </h3>

                        <p class="mt-2 text-xs leading-6 text-slate-600 sm:text-sm sm:leading-7">
                            Mendukung perkembangan dan pembelajaran
                            sesuai tahap tumbuh kembang, minat,
                            serta kemampuan setiap anak.
                        </p>



                    </div>

                </div>
                </div>

            </div>

        </div>

        <!-- GELOMBANG PEMBATAS TENTANG KAMI - PROGRAM -->
        <div class="pointer-events-none absolute bottom-0 left-0 z-20 w-full overflow-hidden leading-none">
            <svg
                class="block h-24 w-full md:h-28"
                viewBox="0 0 1440 120"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg">

                <path
                    d="M0 35
                    C180 95 300 95 480 55
                    C660 5 790 5 960 55
                    C1140 100 1300 95 1440 35
                    L1440 120 L0 120 Z"
                    fill="#FFFFFF" />
            </svg>
        </div>

    </section>

    <!-- ================= PROGRAM PENDIDIKAN ================= -->
    <section id="program"
    class="relative overflow-hidden bg-white px-6 pb-36 pt-12 lg:pb-44 lg:pt-16 scroll-mt-24">

        <!-- ORNAMEN -->
        <div class="pointer-events-none absolute -left-16 top-20 h-40 w-40 rounded-full bg-orange-100"></div>
        <div class="pointer-events-none absolute -right-16 bottom-10 h-48 w-48 rounded-full bg-blue-100"></div>

        <!-- AKSEN KECIL SAMPING -->
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="left: 6%; top: 16%; font-size: 22px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 3.8%; top: 64%; font-size: 15px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 7.5%; bottom: 18%; width: 10px; height: 10px; border-radius: 9999px; border: 2px solid #fdba74;"></span>
        <span aria-hidden="true" class="twinkle-soft pointer-events-none absolute hidden select-none lg:block" style="right: 6%; top: 14%; font-size: 20px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 4%; top: 52%; font-size: 16px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="right: 7.5%; top: 28%; width: 11px; height: 11px; border-radius: 9999px; border: 2px solid #93c5fd;"></span>

        <div class="relative z-10 mx-auto max-w-7xl">

            <!-- JUDUL SECTION -->
            <div class="text-center">

                <!-- <span class="inline-block rounded-lg bg-[#FFE5CC] px-5 py-2 text-3xl font-bold text-[#E87924] md:text-4xl lg:text-5xl">
                    Program Pendidikan
                </span> -->

                <h2 class="hero-fade-up scroll-replay mt-1 text-3xl font-extrabold text-blue-950 sm:text-4xl">
                    Pilihan Program untuk Si Kecil
                </h2>

                <p class="hero-fade-up scroll-replay mx-auto mt-4 max-w-2xl leading-8 text-slate-600" style="animation-delay: .18s;">
                    PAUD Haqqul Yaqin menyediakan program pendidikan
                    untuk mendukung perjalanan belajar anak usia dini.
                </p>

            </div>


            <!-- KARTU PROGRAM -->
            <div class="program-grid mt-16 grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 md:gap-8 lg:gap-9">

                <!-- PROGRAM KB -->
                <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: .12s;">
                <article class="program-card group flex h-full w-full flex-col overflow-hidden rounded-3xl border border-orange-100 bg-white">

                    <!-- FOTO -->
                    <div class="program-image relative overflow-hidden bg-orange-50">

                        <img
                            src="{{ asset('images/fotoprogramKB.jpg') }}"
                            alt="Kegiatan Program Kelompok Bermain"
                            class="h-full w-full object-cover object-center">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent"></div>

                    </div>

                    <!-- KONTEN -->
                    <div class="flex flex-1 flex-col px-7 pb-12 pt-6 sm:px-8">

                        <div class="mb-4 flex items-center justify-between gap-3">

                            <span class="inline-flex items-center rounded-full bg-orange-100 px-4 py-2 text-xs font-bold tracking-wide text-orange-700">
                                PROGRAM 01
                            </span>

                            <span class="h-2.5 w-2.5 rounded-full bg-orange-400"></span>

                        </div>

                        <h3 class="text-xl font-extrabold leading-snug text-blue-950 sm:text-2xl">
                            Kelompok Bermain (KB)
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Program yang mendukung tahap awal pengalaman
                            belajar anak melalui kegiatan bermain,
                            interaksi, dan eksplorasi lingkungan.
                        </p>

                    </div>

                </article>
                </div>


                <!-- PROGRAM TK -->
                <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: .26s;">
                <article class="program-card group flex h-full w-full flex-col overflow-hidden rounded-3xl border border-blue-100 bg-white">

                    <!-- FOTO -->
                    <div class="program-image relative overflow-hidden bg-blue-50">

                        <img
                            src="{{ asset('images/fotoprogramTK.jpg') }}"
                            alt="Kegiatan Program Taman Kanak-Kanak"
                            class="h-full w-full object-cover object-center">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent"></div>

                    </div>

                    <!-- KONTEN -->
                    <div class="flex flex-1 flex-col px-7 pb-12 pt-6 sm:px-8">

                        <div class="mb-4 flex items-center justify-between gap-3">

                            <span class="inline-flex items-center rounded-full bg-blue-100 px-4 py-2 text-xs font-bold tracking-wide text-blue-700">
                                PROGRAM 02
                            </span>

                            <span class="h-2.5 w-2.5 rounded-full bg-blue-400"></span>

                        </div>

                        <h3 class="text-xl font-extrabold leading-snug text-blue-950 sm:text-2xl">
                            Taman Kanak-Kanak (TK)
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            Program yang mendukung perkembangan anak
                            melalui pengalaman belajar, pengenalan
                            lingkungan, dan kegiatan edukatif.
                        </p>

                    </div>

                </article>
                </div>

            </div>

        </div>

        <!-- GELOMBANG PEMBATAS AKADEMIK - KEGIATAN -->
        <div class="pointer-events-none absolute bottom-0 left-0 z-20 w-full overflow-hidden leading-none">
            <svg
                class="block h-20 w-full sm:h-24 md:h-28"
                style="transform: translateY(1px);"
                viewBox="0 0 1440 120"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">

                <path
                    d="M0 35
                    C180 95 300 95 480 55
                    C660 5 790 5 960 55
                    C1140 100 1300 95 1440 35
                    L1440 120 L0 120 Z"
                    fill="#DCEEF7" />
            </svg>
        </div>
    </section>


    <!-- ================= KEGIATAN SEKOLAH ================= -->
    <section id="kegiatan" class="relative overflow-hidden bg-[#DCEEF7] px-4 pb-16 pt-10 sm:px-6 sm:pb-20 sm:pt-12 scroll-mt-24 lg:pb-24 lg:pt-14">
        <style>
            #kegiatan {
                background-color: #DCEEF7;
            }
            #kegiatan .activity-stage {
                position: relative;
                width: 100%;
                height: 440px;
                overflow: hidden;
                border-radius: 1.5rem;
                background-color: #0f3f7a;
                box-shadow: 0 22px 48px rgba(8, 47, 99, 0.28);
            }
            @media (min-width: 640px) {
                #kegiatan .activity-stage {
                    height: 510px;
                }
            }
            @media (min-width: 1024px) {
                #kegiatan .activity-stage {
                    height: 550px;
                }
            }
            #kegiatan .activity-slide {
                position: absolute;
                inset: 0;
                opacity: 0;
                pointer-events: none;
                transition: opacity 650ms cubic-bezier(.22, 1, .36, 1);
                z-index: 1;
            }
            #kegiatan .activity-slide.is-active {
                opacity: 1;
                pointer-events: auto;
                z-index: 2;
            }
            #kegiatan .activity-slide-img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                display: block;
                transition: transform 800ms cubic-bezier(.22, 1, .36, 1), filter 600ms ease;
                will-change: transform;
            }
            #kegiatan .activity-stage:hover .activity-slide.is-active .activity-slide-img {
                transform: scale(1.08);
                filter: brightness(1.05) saturate(1.08);
            }
            @media (prefers-reduced-motion: reduce) {
                #kegiatan .activity-slide-img {
                    transition: none !important;
                }
                #kegiatan .activity-stage:hover .activity-slide.is-active .activity-slide-img {
                    transform: none;
                }
            }
            #kegiatan .activity-slide-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    to top,
                    rgba(14, 79, 168, 0.94) 0%,
                    rgba(14, 79, 168, 0.72) 34%,
                    rgba(15, 48, 102, 0.24) 64%,
                    rgba(15, 48, 102, 0.06) 100%
                );
            }
            #kegiatan .activity-nav-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                z-index: 20;
                width: 44px;
                height: 44px;
                border-radius: 9999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: rgba(34, 128, 232, 0.85);
                color: #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.25);
                box-shadow: 0 8px 20px rgba(8, 47, 99, 0.28);
                cursor: pointer;
                transition: background-color 200ms ease, transform 200ms ease;
            }
            #kegiatan .activity-nav-btn:hover {
                background: rgba(29, 78, 216, 0.95);
                transform: translateY(-50%) scale(1.06);
            }
            #kegiatan .activity-dot {
                height: 9px;
                width: 9px;
                border-radius: 9999px;
                background: rgba(36, 84, 119, 0.25);
                border: 0;
                padding: 0;
                cursor: pointer;
                transition: width 300ms ease, background-color 300ms ease;
            }
            #kegiatan .activity-dot.is-active {
                width: 34px;
                background: #F59E0B;
            }
            #kegiatan .activity-thumbs {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0.75rem;
                margin-top: 1.5rem;
            }
            @media (min-width: 640px) {
                #kegiatan .activity-thumbs {
                    grid-template-columns: repeat(6, minmax(0, 1fr));
                    gap: 1rem;
                }
            }
            #kegiatan .activity-thumb {
                position: relative;
                display: block;
                width: 100%;
                aspect-ratio: 16 / 10;
                overflow: hidden;
                border-radius: 0.85rem;
                border: 2.5px solid transparent;
                padding: 0;
                background: #0f3f7a;
                opacity: 0.68;
                cursor: pointer;
                transition: opacity 250ms ease, border-color 250ms ease, transform 250ms ease, box-shadow 250ms ease;
            }
            #kegiatan .activity-thumb:hover {
                opacity: 0.95;
                transform: translateY(-2px);
            }
            #kegiatan .activity-thumb.is-active {
                opacity: 1;
                border-color: #F59E0B;
                box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.35), 0 10px 22px rgba(36, 84, 119, 0.22);
            }
            #kegiatan .activity-thumb img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                transition: transform 350ms ease;
            }
            #kegiatan .activity-thumb:hover img {
                transform: scale(1.06);
            }
            #kegiatan .activity-thumb::after {
                content: "";
                position: absolute;
                inset: 0;
                background: rgba(15, 55, 120, 0.22);
                transition: opacity 250ms ease;
                pointer-events: none;
            }
            #kegiatan .activity-thumb.is-active::after {
                opacity: 0;
            }
        </style>

        <!-- DEKORASI BACKGROUND -->
        <div class="pointer-events-none absolute -left-24 top-16 h-64 w-64 rounded-full bg-white/45"></div>
        <div class="pointer-events-none absolute -right-20 bottom-12 h-72 w-72 rounded-full bg-[#A9D2E6]/45"></div>

        <!-- AKSEN KECIL SAMPING -->
        <span aria-hidden="true" class="twinkle-soft pointer-events-none absolute hidden select-none lg:block" style="left: 4.5%; top: 18%; font-size: 20px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 3.2%; bottom: 22%; font-size: 15px; color: #2563eb; opacity: .55;">✦</span>
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="right: 4.5%; top: 20%; font-size: 19px; color: #2563eb; opacity: .55;">✦</span>
        <span aria-hidden="true" class="twinkle-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 3.5%; bottom: 24%; font-size: 16px; color: #fb923c;">✦</span>

        <div class="relative z-10 mx-auto max-w-6xl">

            <!-- JUDUL SECTION KEGIATAN -->
            <div class="mx-auto mb-8 max-w-2xl text-center sm:mb-10">
                <span class="hero-fade-up scroll-replay inline-flex items-center rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700 shadow-sm">
                    Kegiatan Sekolah
                </span>
                <h2 class="hero-fade-up scroll-replay mt-4 text-3xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .12s;">
                    Galeri Kegiatan PAUD Haqqul Yaqin
                </h2>
                <p class="hero-fade-up scroll-replay mt-3 text-sm leading-7 text-[#45677D] sm:text-base" style="animation-delay: .22s;">
                    Dokumentasi berbagai aktivitas belajar, bermain, dan momen kebersamaan anak-anak di lingkungan sekolah.
                </p>
            </div>

            <!-- SLIDER UTAMA KEGIATAN -->
            <div id="activity-slider-wrapper" class="hero-fade-up scroll-replay relative" style="animation-delay: .28s;">
                <div id="activity-slides" class="activity-stage">
                    @php
                        $kegiatanContoh = [
                            [
                                'foto' => 'fotoprogramKB.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'KELOMPOK BERMAIN'],
                                'judul' => 'Belajar Seru melalui Permainan Bersama',
                                'deskripsi' => 'Anak-anak Kelompok Bermain belajar, bereksplorasi, dan melatih motorik bersama teman-teman melalui permainan edukatif yang menyenangkan.',
                                'lokasi' => 'Mertoyudan, Magelang',
                                'tanggal' => '2026-12-10',
                            ],
                            [
                                'foto' => 'fotoprogramTK.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'TAMAN KANAK-KANAK'],
                                'judul' => 'Aktivitas Kreatif untuk Mengasah Imajinasi Si Kecil',
                                'deskripsi' => 'Kegiatan seni dan kreativitas harian membantu anak mengenal lingkungan, melatih kepercayaan diri, serta mengembangkan potensi sejak dini.',
                                'lokasi' => 'Mertoyudan, Magelang',
                                'tanggal' => '2026-11-28',
                            ],
                            [
                                'foto' => 'belajar_menyenangkan.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'KEBERSAMAAN'],
                                'judul' => 'Tumbuh dan Belajar Bersama Teman Sebaya',
                                'deskripsi' => 'Momen kebersamaan di kelas dan halaman sekolah menjadi pengalaman sosial yang hangat untuk membangun kemandirian anak.',
                                'lokasi' => 'PAUD Haqqul Yaqin',
                                'tanggal' => '2026-11-15',
                            ],
                            [
                                'foto' => 'penuh_kepedulian.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'PENDAMPINGAN'],
                                'judul' => 'Lingkungan Belajar yang Hangat dan Penuh Kepedulian',
                                'deskripsi' => 'Para pendidik mendampingi setiap anak dengan penuh perhatian agar si kecil merasa nyaman, aman, dan bersemangat saat belajar.',
                                'lokasi' => 'PAUD Haqqul Yaqin',
                                'tanggal' => '2026-10-29',
                            ],
                            [
                                'foto' => 'mendukung_potensi.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'POTENSI ANAK'],
                                'judul' => 'Eksplorasi Minat dan Potensi Anak Setiap Hari',
                                'deskripsi' => 'Beragam kegiatan tematik dirancang sesuai tahap tumbuh kembang untuk menumbuhkan rasa ingin tahu dan bakat masing-masing anak.',
                                'lokasi' => 'Mertoyudan, Magelang',
                                'tanggal' => '2026-10-14',
                            ],
                            [
                                'foto' => 'paud-haqqul-yaqin.jpg',
                                'badges' => ['KEGIATAN', 'BERITA FOTO', 'PAUD HAQQUL YAQIN'],
                                'judul' => 'Suasana Ceria di Lingkungan PAUD Haqqul Yaqin',
                                'deskripsi' => 'Lingkungan sekolah yang ramah anak mendukung proses belajar, bermain, dan bertumbuh bersama setiap hari.',
                                'lokasi' => 'Mertoyudan, Magelang',
                                'tanggal' => '2026-09-25',
                            ],
                        ];
                    @endphp

                    @foreach ($kegiatanContoh as $index => $kegiatanItem)
                        <article class="activity-slide {{ $index === 0 ? 'is-active' : '' }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                            <img src="{{ asset('images/' . $kegiatanItem['foto']) }}" alt="{{ $kegiatanItem['judul'] }}" class="activity-slide-img" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                            <div class="activity-slide-overlay"></div>

                            <div class="absolute inset-0 z-10 flex items-end p-6 sm:p-10 lg:p-12">
                                <div class="max-w-3xl text-white">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($kegiatanItem['badges'] as $badge)
                                            <span class="rounded-full bg-yellow-400 px-3 py-1 text-[10px] font-black uppercase tracking-wide text-blue-950 shadow-sm sm:text-xs">{{ $badge }}</span>
                                        @endforeach
                                    </div>
                                    <h3 class="mt-4 text-xl font-black leading-tight text-white drop-shadow-sm sm:text-3xl lg:text-[2rem]">
                                        {{ $kegiatanItem['judul'] }}
                                    </h3>
                                    <p class="mt-2.5 max-w-2xl text-xs leading-6 text-blue-50/95 sm:text-sm sm:leading-7 lg:text-base">
                                        {{ $kegiatanItem['deskripsi'] }}
                                    </p>
                                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold text-blue-100 sm:text-sm">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="h-4 w-4 shrink-0 text-yellow-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                <circle cx="12" cy="10" r="3"></circle>
                                            </svg>
                                            {{ $kegiatanItem['lokasi'] }}
                                        </span>
                                        <time class="inline-flex items-center gap-1.5" datetime="{{ $kegiatanItem['tanggal'] }}">
                                            <svg class="h-4 w-4 shrink-0 text-yellow-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            {{ $kegiatanItem['tanggal'] }}
                                        </time>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <!-- TOMBOL NAVIGASI SLIDER -->
                    <button type="button" id="activity-prev" aria-label="Kegiatan sebelumnya" class="activity-nav-btn" style="left: 16px;">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="15 18 9 12 15 6"></polyline>
                        </svg>
                    </button>
                    <button type="button" id="activity-next" aria-label="Kegiatan berikutnya" class="activity-nav-btn" style="right: 16px;">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </div>

                <!-- INDIKATOR DOTS -->
                <div id="activity-dots" class="mt-5 flex items-center justify-center gap-2" aria-label="Pilih kegiatan">
                    @foreach ($kegiatanContoh as $index => $kegiatanItem)
                        <button type="button" class="activity-dot {{ $index === 0 ? 'is-active' : '' }}" data-slide="{{ $index }}" aria-label="Tampilkan kegiatan {{ $index + 1 }}"></button>
                    @endforeach
                </div>

                <!-- THUMBNAIL PRATINJAU -->
                <div class="activity-thumbs" aria-label="Pratinjau kegiatan">
                    @foreach ($kegiatanContoh as $index => $kegiatanItem)
                        <button type="button" class="activity-thumb {{ $index === 0 ? 'is-active' : '' }}" data-slide="{{ $index }}" aria-label="Lihat kegiatan: {{ $kegiatanItem['judul'] }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
                            <img src="{{ asset('images/' . $kegiatanItem['foto']) }}" alt="{{ $kegiatanItem['judul'] }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- ================= BERITA SEKOLAH ================= -->
    <section id="berita" class="relative overflow-hidden bg-[#FFF8ED] px-6 py-20 scroll-mt-24 lg:py-24">
        <style>
            #berita .news-grid {
                display: grid;
                width: 100%;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1.75rem;
            }
            @media (max-width: 900px) {
                #berita .news-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            }
            @media (max-width: 600px) {
                #berita .news-grid { grid-template-columns: minmax(0, 1fr); }
            }
            #berita .news-card {
                display: flex;
                flex-direction: column;
                height: 100%;
                width: 100%;
                overflow: hidden;
                border-radius: 1.5rem;
                background: #ffffff;
                border: 1px solid rgba(251, 146, 60, 0.16);
                box-shadow: 0 6px 24px rgba(30, 64, 120, 0.06);
                transition:
                    transform 450ms cubic-bezier(.22, 1, .36, 1),
                    box-shadow 450ms ease,
                    border-color 350ms ease;
            }
            #berita .news-card:hover,
            #berita .news-card:focus-within {
                transform: translateY(-10px);
                box-shadow: 0 22px 44px rgba(30, 64, 120, 0.14), 0 8px 18px rgba(249, 115, 22, 0.10);
                border-color: rgba(249, 115, 22, 0.45);
            }
            #berita .news-card-photo {
                position: relative;
                display: block;
                overflow: hidden;
                aspect-ratio: 4 / 3;
                background-color: #dbeafe;
            }
            #berita .news-card-photo img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition:
                    transform 750ms cubic-bezier(.22, 1, .36, 1),
                    filter 550ms ease;
            }
            #berita .news-card:hover .news-card-photo img,
            #berita .news-card:focus-within .news-card-photo img {
                transform: scale(1.12);
                filter: brightness(1.06) saturate(1.12);
            }
            #berita .news-card-photo::after {
                content: "";
                position: absolute;
                inset: 0;
                z-index: 2;
                pointer-events: none;
                background: linear-gradient(
                    115deg,
                    transparent 25%,
                    rgba(255, 255, 255, 0.38) 50%,
                    transparent 75%
                );
                transform: translateX(-125%);
                transition: transform 850ms ease;
            }
            #berita .news-card:hover .news-card-photo::after,
            #berita .news-card:focus-within .news-card-photo::after {
                transform: translateX(125%);
            }
            #berita .news-card-title {
                color: #102a56;
                transition: color 250ms ease, transform 300ms ease;
            }
            #berita .news-card:hover .news-card-title,
            #berita .news-card:focus-within .news-card-title {
                color: #ea580c;
                transform: translateX(3px);
            }
            #berita .news-card-badge {
                transition: transform 300ms ease, background-color 250ms ease, color 250ms ease;
            }
            #berita .news-card:hover .news-card-badge {
                transform: translateY(-2px);
            }
            @media (prefers-reduced-motion: reduce) {
                #berita .news-card,
                #berita .news-card-photo img,
                #berita .news-card-photo::after,
                #berita .news-card-title,
                #berita .news-card-badge {
                    transition: none !important;
                }
                #berita .news-card:hover,
                #berita .news-card:focus-within,
                #berita .news-card:hover .news-card-photo img,
                #berita .news-card:focus-within .news-card-photo img {
                    transform: none;
                }
            }
        </style>
        <!-- Gelombang biru muda di batas Kegiatan ke Berita -->
        <div class="pointer-events-none absolute left-0 top-0 z-0 w-full overflow-hidden leading-none">
            <svg class="block h-16 w-full sm:h-20" style="transform: translateY(-1px);" viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0 0H1440V35 C1260 95 1140 95 960 55 C790 5 660 5 480 55 C300 95 180 95 0 35Z" fill="#DCEEF7" />
            </svg>
        </div>

        <!-- AKSEN KECIL SAMPING -->
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="left: 4.5%; top: 22%; font-size: 20px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 3.5%; bottom: 18%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle-soft pointer-events-none absolute hidden select-none lg:block" style="right: 4.5%; top: 24%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 3.5%; bottom: 20%; font-size: 16px; color: #fb923c;">✦</span>
        <div class="relative z-10 mx-auto max-w-[1080px] pt-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="hero-fade-up scroll-replay inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-black uppercase tracking-wider text-orange-700">Kabar Sekolah</span>
                <h2 class="hero-fade-up scroll-replay mt-4 text-3xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .12s;">Berita &amp; Informasi PAUD</h2>
                <p class="hero-fade-up scroll-replay mt-3 text-sm leading-7 text-slate-600" style="animation-delay: .22s;">Ikuti kabar terbaru, dokumentasi kegiatan, dan informasi penting dari PAUD Haqqul Yaqin.</p>
            </div>
            <div class="news-grid mt-10">
                @php
                    $beritaContoh = [
                        [
                            'foto' => 'famget.jpg',
                            'tanggal' => '10 Desember 2026',
                            'judul' => 'Kebersamaan Hangat dalam Kegiatan Family Gathering PAUD Haqqul Yaqin',
                            'ringkasan' => 'Orang tua, guru, dan anak-anak mengikuti kegiatan kebersamaan yang penuh keceriaan untuk mempererat silaturahmi keluarga besar sekolah.',
                            'tags' => ['Berita', 'Kebersamaan', 'PAUD'],
                        ],
                        [
                            'foto' => 'fotoprogramKB.jpg',
                            'tanggal' => '28 November 2026',
                            'judul' => 'Keseruan Anak Kelompok Bermain dalam Permainan Edukatif Harian',
                            'ringkasan' => 'Melalui aktivitas bermain bersama, anak-anak Kelompok Bermain melatih motorik, keberanian, serta keterampilan bersosialisasi dengan ceria.',
                            'tags' => ['Berita', 'Kelompok Bermain', 'Sekolah'],
                        ],
                        [
                            'foto' => 'fotoprogramTK.jpg',
                            'tanggal' => '15 November 2026',
                            'judul' => 'Mengasah Kreativitas dan Kemandirian Siswa Taman Kanak-Kanak',
                            'ringkasan' => 'Beragam aktivitas tematik dan kreatif di kelas TK membantu si kecil bertumbuh lebih mandiri serta siap melangkah ke jenjang berikutnya.',
                            'tags' => ['Berita', 'Taman Kanak-Kanak', 'Kreativitas'],
                        ],
                    ];
                @endphp
                @foreach ($beritaContoh as $index => $berita)
                    <div class="hero-fade-up scroll-replay flex h-full" style="animation-delay: {{ 0.1 + ($index * 0.14) }}s;">
                        <article class="news-card min-w-0">
                            <a href="#berita" class="news-card-photo" aria-label="Lihat foto berita: {{ $berita['judul'] }}">
                                <img src="{{ asset('images/' . $berita['foto']) }}" alt="{{ $berita['judul'] }}" loading="lazy">
                                <span class="pointer-events-none absolute inset-0 bg-gradient-to-t from-blue-950/45 via-transparent to-transparent"></span>
                            </a>
                            <div class="flex flex-1 flex-col p-5 sm:p-6">
                                <p class="text-xs font-semibold text-slate-500">{{ $berita['tanggal'] }}</p>
                                <h3 class="news-card-title mt-2 text-base font-extrabold leading-snug">
                                    <a href="#berita">{{ $berita['judul'] }}</a>
                                </h3>
                                <p class="mt-2.5 line-clamp-3 text-sm leading-6 text-slate-600">{{ $berita['ringkasan'] }}</p>
                                <div class="mt-auto flex flex-wrap gap-2 pt-4 text-xs font-semibold text-orange-700">
                                    @foreach ($berita['tags'] as $tag)
                                        <span class="news-card-badge rounded-full bg-orange-100 px-2.5 py-1">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.getElementById('activity-slider-wrapper');
            const slides = [...document.querySelectorAll('#kegiatan .activity-slide')];
            const dots = [...document.querySelectorAll('#kegiatan .activity-dot')];
            const thumbs = [...document.querySelectorAll('#kegiatan .activity-thumb')];
            if (!slides.length) return;

            let active = 0;
            let timerId = null;

            const show = (index) => {
                active = (index + slides.length) % slides.length;
                slides.forEach((slide, i) => {
                    slide.classList.toggle('is-active', i === active);
                    slide.setAttribute('aria-hidden', i === active ? 'false' : 'true');
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('is-active', i === active);
                });
                thumbs.forEach((thumb, i) => {
                    thumb.classList.toggle('is-active', i === active);
                    thumb.setAttribute('aria-pressed', i === active ? 'true' : 'false');
                });
            };

            const startAuto = () => {
                stopAuto();
                timerId = setInterval(() => show(active + 1), 4000);
            };

            const stopAuto = () => {
                if (timerId) {
                    clearInterval(timerId);
                    timerId = null;
                }
            };

            document.getElementById('activity-prev')?.addEventListener('click', () => {
                show(active - 1);
                startAuto();
            });
            document.getElementById('activity-next')?.addEventListener('click', () => {
                show(active + 1);
                startAuto();
            });
            dots.forEach((dot) => dot.addEventListener('click', () => {
                show(Number(dot.dataset.slide));
                startAuto();
            }));
            thumbs.forEach((thumb) => thumb.addEventListener('click', () => {
                show(Number(thumb.dataset.slide));
                startAuto();
            }));

            startAuto();
        });
    </script>

<!-- ================= PENDAFTARAN ================= -->
<section id="pendaftaran"
    class="relative overflow-hidden bg-[#FFF8ED] px-4 py-14 sm:px-6 lg:py-20 scroll-mt-24">

    <!-- DEKORASI -->
    <div class="pointer-events-none absolute left-[8%] top-12 h-5 w-5 rounded-full bg-[#FFB45E]/40"></div>
    <div class="pointer-events-none absolute right-[10%] bottom-16 h-7 w-7 rounded-full bg-[#A9D2E6]/50"></div>
    <span aria-hidden="true" class="twinkle-soft pointer-events-none absolute hidden select-none lg:block" style="left: 4.5%; top: 38%; font-size: 20px; color: #fb923c;">✦</span>
    <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="left: 6%; bottom: 18%; font-size: 14px; color: #60a5fa;">✦</span>
    <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="right: 5%; top: 26%; font-size: 19px; color: #60a5fa;">✦</span>
    <span aria-hidden="true" class="twinkle-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 4.5%; bottom: 32%; font-size: 15px; color: #fb923c;">✦</span>

    <!-- JUDUL PPDB DI LUAR GELOMBANG -->
    <div class="hero-fade-up scroll-replay relative z-20 mb-5 text-center">
        <span class="inline-block rounded-full bg-orange-100 px-5 py-2 text-xl font-black text-orange-700 md:text-2xl lg:text-3xl">
            Penerimaan Peserta Didik Baru
        </span>
    </div>

    <!-- BINGKAI GELOMBANG -->
    <div class="relative isolate mx-auto min-h-[560px] max-w-6xl overflow-hidden
            sm:min-h-[520px] lg:min-h-[500px]">

        <!-- BACKGROUND GELOMBANG BIRU -->
        <svg
            class="pointer-events-none absolute inset-0 z-0 h-full w-full"
            viewBox="0 0 1000 400"
            preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">

            <path
                d="
                M 75,45
                C 105,15 145,15 180,32
                C 215,49 245,45 280,28
                C 315,10 355,15 390,32
                C 425,49 460,48 495,29
                C 530,10 570,15 605,32
                C 640,49 675,48 710,29
                C 745,10 785,15 820,32
                C 855,49 895,45 925,45
                C 955,45 965,75 950,100
                C 935,125 935,155 952,180
                C 969,205 965,235 945,255
                C 925,275 925,305 942,330
                C 959,355 940,380 910,370
                C 875,360 845,360 810,377
                C 775,394 735,390 700,373
                C 665,356 630,357 595,375
                C 560,393 520,390 485,373
                C 450,356 415,357 380,375
                C 345,393 305,390 270,373
                C 235,356 200,357 165,375
                C 130,393 90,380 80,355
                C 70,330 65,305 48,285
                C 31,265 35,235 52,210
                C 69,185 69,155 52,130
                C 35,105 45,65 75,45
                Z
                "
                fill="#DCEEF7"
                stroke="#A9D2E6"
                stroke-width="4"
                vector-effect="non-scaling-stroke" />
        </svg>

        <!-- SEMUA KONTEN DI DALAM GELOMBANG -->
        <div class="relative z-10 flex min-h-[560px] flex-col items-center justify-center gap-0 px-5 py-14 text-center sm:min-h-[520px] sm:px-12 sm:py-12 lg:min-h-[500px] lg:px-20 lg:py-12">

            <!-- JUDUL -->
            <h2 class="hero-fade-up scroll-replay mx-auto max-w-3xl text-base font-extrabold leading-tight text-[#245477] sm:text-lg lg:text-xl">
                Mulai Perjalanan Belajar Si Kecil Bersama Kami
            </h2>

            <!-- DESKRIPSI -->
            <p class="hero-fade-up scroll-replay mx-auto mt-3 max-w-2xl text-xs leading-6 text-[#45677D] sm:text-sm sm:leading-7" style="animation-delay: .14s;">
                Isi formulir secara online. Setelah dikirim, data masuk ke admin untuk diverifikasi. Cetak bukti pendaftaran dan serahkan berkas pendukung langsung ke sekolah.
            </p>

            <!-- CARD PENDAFTARAN -->
            <div class="hero-fade-up scroll-replay mx-auto mt-5 w-full max-w-3xl text-left sm:mt-6" style="animation-delay: .24s;">

                <div class="rounded-2xl border-2 border-orange-300 bg-white/95 p-4 shadow-md sm:p-5 lg:p-6">

                    <!-- LABEL -->
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">

                        <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-orange-700">
                            ✨ Satu Alur Online
                        </span>

                        <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2 py-1 text-[9px] font-bold text-emerald-700">
                            Praktis & Cepat
                        </span>

                    </div>

                    <!-- JUDUL CARD -->
                    <h3 class="text-sm font-extrabold text-blue-950 sm:text-base">
                        Isi Formulir Pendaftaran
                    </h3>

                    <!-- DESKRIPSI CARD -->
                    <p class="mt-2 text-xs leading-6 text-slate-600">
                        Isi data calon siswa secara langsung di website tanpa perlu mencetak berkas. Nomor registrasi diterbitkan setelah pendaftaran berhasil.
                    </p>

                    <!-- KEUNGGULAN -->
                    <ul class="mt-3 space-y-2 text-xs font-medium text-slate-600">

                        <li class="flex items-start gap-2">
                            <span class="font-bold text-emerald-500">✓</span>
                            <span>Pengisian formulir melalui HP atau komputer</span>
                        </li>

                        <li class="flex items-start gap-2">
                            <span class="font-bold text-emerald-500">✓</span>
                            <span>Konfirmasi pendaftaran melalui WhatsApp</span>
                        </li>

                    </ul>

                    <!-- TOMBOL -->
                    <div class="mt-4 border-t border-orange-100 pt-3">

                        <a
                            href="{{ route('pendaftaran.create') }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#FF8A24] px-3 py-3 text-xs font-bold text-white shadow-sm transition duration-200 hover:bg-[#F47B12]">

                            Isi Formulir Pendaftaran
                            <span aria-hidden="true">→</span>

                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


</main>





<!-- ================= FOOTER ================= -->
<footer class="relative overflow-hidden bg-blue-950 px-6 pb-6 pt-20 text-white">

    <!-- GELOMBANG ATAS FOOTER -->
    <div class="pointer-events-none absolute left-0 top-0 w-full overflow-hidden leading-none">
        <svg
            class="block h-10 w-full"
            viewBox="0 0 1440 60"
            preserveAspectRatio="none"
            xmlns="http://www.w3.org/2000/svg">

            <path
                d="M0,30 C180,70 320,0 500,30 C700,65 850,5 1050,30 C1220,60 1340,5 1440,30 L1440,0 L0,0 Z"
                fill="#FFF8ED" />

        </svg>
    </div>


    <div class="relative mx-auto max-w-7xl pt-8">

        <!-- IDENTITAS SEKOLAH DAN NAVIGASI -->
        <div class="hero-fade-up scroll-replay flex flex-col justify-between gap-8 md:flex-row md:items-center">

            <!-- IDENTITAS -->
            <div>
                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white p-1.5">
                        <img
                            src="{{ asset('images/logo-paud.png') }}"
                            alt="Logo PAUD Haqqul Yaqin"
                            class="h-full w-full object-contain">
                    </div>

                    <div>
                        <h2 class="text-xl font-extrabold text-white">
                            PAUD Haqqul Yaqin
                        </h2>

                        <p class="mt-1 text-sm text-blue-200">
                            Pendidikan Anak Usia Dini
                        </p>
                    </div>

                </div>
            </div>


            <!-- NAVIGASI -->
            <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-medium text-blue-100">

                <a href="#beranda" class="transition hover:text-orange-400">
                    Beranda
                </a>

                <a href="#tentang" class="transition hover:text-orange-400">
                    Tentang Kami
                </a>

                <a href="#program" class="transition hover:text-orange-400">
                    Program
                </a>

                <a href="#pendaftaran" class="transition hover:text-orange-400">
                    Pendaftaran
                </a>

            </nav>

        </div>


        <!-- GARIS PEMISAH -->
        <div class="my-9 border-t border-white/25"></div>


        <!-- INFORMASI KONTAK DAN ALAMAT -->
        <div class="grid gap-10 md:grid-cols-2 lg:gap-20">


            <!-- KONTAK -->
            <div class="hero-fade-up scroll-replay" style="animation-delay: .1s;">

                <h3 class="text-lg font-extrabold text-white">
                    Hubungi Kami
                </h3>

                <p class="mt-2 text-sm leading-6 text-blue-200">
                    Silakan hubungi kami untuk mendapatkan
                    informasi lebih lanjut mengenai PAUD Haqqul Yaqin.
                </p>

                <div class="mt-6 grid grid-cols-1 gap-x-5 gap-y-5 sm:grid-cols-2">

                    <!-- TELEPON -->
                    <a href="tel:+6281225852505"
                        class="group flex min-w-0 items-center gap-3">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-400/15 text-lg text-orange-300">
                            ☎
                        </span>

                        <span class="min-w-0">
                            <span class="block text-xs text-blue-300">
                                Telepon / WhatsApp
                            </span>
                            <span class="block text-sm font-semibold text-white group-hover:text-orange-300">
                                +62 812-2585-2505
                            </span>
                        </span>
                    </a>

                    <!-- TIKTOK -->
                    <div class="flex min-w-0 items-center gap-3">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-400/15 text-lg text-orange-300">
                            ♪
                        </span>

                        <span class="min-w-0">
                            <span class="block text-xs text-blue-300">
                                TikTok
                            </span>
                            <span class="block text-sm font-semibold text-white">
                                @paudhaqqulyaqin
                            </span>
                        </span>
                    </div>

                    <!-- INSTAGRAM -->
                    <div class="flex min-w-0 items-center gap-3">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-400/15 text-lg text-orange-300">
                            ◎
                        </span>

                        <span class="min-w-0">
                            <span class="block text-xs text-blue-300">
                                Instagram
                            </span>
                            <span class="block text-sm font-semibold text-white">
                                @paudhaqqulyaqin
                            </span>
                        </span>
                    </div>

                    <!-- EMAIL -->
                    <a href="mailto:humas@haqqulyaqin.or.id"
                        class="flex min-w-0 items-center gap-3">

                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-orange-400/15 text-lg text-orange-300">
                            ✉
                        </span>

                        <span class="min-w-0">
                            <span class="block text-xs text-blue-300">
                                Email
                            </span>
                            <span class="block break-all text-sm font-semibold text-white">
                                humas@haqqulyaqin.or.id
                            </span>
                        </span>
                    </a>

                </div>
            </div>
            <!-- AKHIR KONTAK -->


            <!-- ALAMAT SEKOLAH -->
            <div class="hero-fade-up scroll-replay" style="animation-delay: .22s;">

                <h3 class="text-lg font-extrabold text-white">
                    Lokasi Sekolah
                </h3>

                <p class="mt-2 text-sm leading-6 text-blue-200">
                    Temukan lokasi PAUD Haqqul Yaqin untuk mengenal
                    lingkungan belajar si kecil lebih dekat.
                </p>


                <div class="mt-6 rounded-2xl border border-white/15 bg-white/[0.06] p-6 transition duration-300 hover:border-orange-300/40 hover:bg-white/[0.09]">

                    <!-- IKON LOKASI -->
                    <h4 class="mt-5 text-base font-extrabold text-white">
                        PAUD Haqqul Yaqin
                    </h4>


                    <p class="mt-3 text-sm leading-7 text-blue-100">
                        Jln. Cempaka RT. 01 RW. 01,
                        Mertoyudan, Kecamatan Mertoyudan,
                        Kabupaten Magelang.
                    </p>

                    <div class="mt-5 h-1 w-14 rounded-full bg-orange-400"></div>

                </div>

            </div>

        </div>


        <!-- GARIS PEMISAH COPYRIGHT -->
        <div class="mt-10 border-t border-white/20"></div>


        <!-- COPYRIGHT -->
        <div class="flex flex-col items-center justify-between gap-3 pt-6 text-center text-xs text-blue-300 sm:flex-row">

            <p>
                &copy; {{ date('Y') }} PAUD Haqqul Yaqin.
                All rights reserved.
            </p>

            <p class="font-medium text-blue-200">
                Belajar • Bermain • Bertumbuh
            </p>

        </div>

    </div>

</footer>
<!-- ================= END FOOTER ================= -->


<!-- ================= JAVASCRIPT HERO SLIDER ================= -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const replayItems = document.querySelectorAll('.scroll-replay');
        const replayObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => entry.target.classList.toggle('is-visible', entry.isIntersecting));
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        replayItems.forEach((item) => replayObserver.observe(item));

        const revealItems = document.querySelectorAll('[data-reveal]');
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealItems.forEach((item) => revealObserver.observe(item));

        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.hero-indicator');

        if (slides.length < 2) {
            return;
        }

        let currentSlide = 0;

        function showSlide(index) {

            slides.forEach((slide, i) => {
                slide.classList.toggle('opacity-100', i === index);
                slide.classList.toggle('opacity-0', i !== index);
            });

            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('w-7', i === index);
                indicator.classList.toggle('w-2.5', i !== index);
                indicator.classList.toggle('bg-orange-400', i === index);
                indicator.classList.toggle('bg-white/70', i !== index);
            });

        }

        setInterval(() => {

            currentSlide = (currentSlide + 1) % slides.length;

            showSlide(currentSlide);

        }, 4000);

    });
</script>

@endsection
