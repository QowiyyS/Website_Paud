@extends('layouts.app')

@section('title', 'Kalender Pendidikan | PAUD Haqqul Yaqin')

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
        .hero-fade-up,
        .hero-fade-up.is-visible {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
        .float-soft, .float-soft-delay, .twinkle, .twinkle-delay { animation: none !important; }
    }

    .hero-chip {
        color: rgba(255, 255, 255, .92);
        background: rgba(255, 255, 255, .15);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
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

    .legend-card,
    .month-card,
    .panel-card {
        position: relative;
        overflow: hidden;
        transition: transform 350ms cubic-bezier(.22, 1, .36, 1), box-shadow 350ms ease, border-color 300ms ease;
    }

    .legend-card:hover,
    .month-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 36px rgba(30, 64, 120, .09);
    }

    .month-card:hover {
        border-color: rgba(251, 146, 60, .55);
    }

    .card-deco-circle-sm {
        position: absolute;
        right: -24px;
        top: -24px;
        width: 76px;
        height: 76px;
        border-radius: 9999px;
        opacity: .45;
        transition: transform 550ms cubic-bezier(.22, 1, .36, 1);
        pointer-events: none;
    }

    .legend-card:hover .card-deco-circle-sm,
    .month-card:hover .card-deco-circle-sm {
        transform: scale(1.28);
    }

    .card-deco-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        width: 100%;
        height: 24px;
        display: block;
        opacity: .5;
        pointer-events: none;
    }

    .sem-tab-btn {
        transition: all 220ms ease;
    }

    .sem-tab-btn.is-active {
        background: linear-gradient(135deg, #1e3a8a, #245477);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(30, 58, 138, .22);
        border-color: transparent;
    }

    @media print {
        header, footer, .no-print {
            display: none !important;
        }
        body, main, section {
            background: white !important;
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }
        .hero-fade-up {
            opacity: 1 !important;
            transform: none !important;
        }
        #semester-1, #semester-2 {
            display: block !important;
        }
        .print-container {
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
        }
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
                <a href="{{ route('landing') }}#tentang" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Profil</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('profil.sekolah') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Profil Sekolah</a>
                    <a href="{{ route('landing') }}#tentang" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">GTK</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ route('landing') }}#program" class="nav-menu-link flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100">Akademik</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#program" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center gap-3 rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Kalender Pendidikan</a>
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
    <!-- ================= HERO KALENDER PENDIDIKAN ================= -->
    <section class="no-print relative isolate min-h-[460px] w-full overflow-hidden bg-blue-900 sm:min-h-[500px]">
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
                    <span>★</span> Agenda &amp; Waktu Pembelajaran
                </div>

                <h1 class="hero-fade-up reveal-item mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl" style="animation-delay: .12s;">
                    Kalender Pendidikan <br>
                    <span class="text-orange-400">PAUD Haqqul Yaqin</span>
                </h1>

                <p class="hero-fade-up reveal-item mt-5 text-base leading-relaxed text-blue-100 sm:text-lg" style="animation-delay: .22s;">
                    Pedoman jadwal kegiatan belajar mengajar Tahun Ajaran <strong>2025/2026</strong> yang merujuk pada Kalender Pendidikan Nasional Kemendikdasmen serta agenda keagamaan Yayasan Hidayatullah Haqqul Yaqin.
                </p>

                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90" style="animation-delay: .32s;">
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Semester Gasal &amp; Genap
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Peringatan Hari Besar
                    </span>
                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-extrabold text-blue-950 shadow-md transition hover:-translate-y-0.5 hover:bg-orange-50">
                        <svg class="h-4 w-4 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Kalender
                    </button>
                </div>
            </div>
        </div>

        <div class="pointer-events-none absolute bottom-0 left-0 z-20 w-full overflow-hidden leading-none">
            <svg class="block h-16 w-full" viewBox="0 0 1440 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,55 C180,100 330,15 520,52 C730,95 850,18 1060,52 C1230,82 1340,25 1440,52 L1440,100 L0,100 Z" fill="#FFF8ED" />
            </svg>
        </div>
    </section>

    <!-- ================= LEGENDA & KALENDER BULANAN ================= -->
    <section class="print-container relative overflow-hidden bg-[#FFF8ED] px-6 lg:px-8" style="padding-top: 4.5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="no-print float-soft pointer-events-none absolute hidden select-none xl:block" style="left: 3.2%; top: 14%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="no-print twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="left: 2.5%; bottom: 20%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="no-print twinkle pointer-events-none absolute hidden select-none xl:block" style="right: 3.2%; top: 16%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="no-print float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.6%; bottom: 22%; font-size: 15px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">

            <!-- LEGENDA KETERANGAN WARNA -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="hero-fade-up reveal-item legend-card rounded-2xl border border-red-200 bg-white p-5 shadow-sm">
                    <span class="card-deco-circle-sm" style="background: #fecaca;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 14px; top: 12px; font-size: 13px; color: #ef4444;">✦</span>
                    <div class="relative z-10 flex items-center gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-500 text-xs font-black text-white shadow-sm">■</span>
                        <div>
                            <span class="block text-xs font-black tracking-wider text-red-800">TANDA MERAH</span>
                            <span class="mt-0.5 block text-xs text-slate-600">Libur Nasional &amp; Libur Semester</span>
                        </div>
                    </div>
                </div>

                <div class="hero-fade-up reveal-item legend-card rounded-2xl border border-orange-200 bg-white p-5 shadow-sm" style="animation-delay: .08s;">
                    <span class="card-deco-circle-sm" style="background: #fed7aa;"></span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 14px; top: 12px; font-size: 13px; color: #f97316;">✦</span>
                    <div class="relative z-10 flex items-center gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-500 text-xs font-black text-white shadow-sm">■</span>
                        <div>
                            <span class="block text-xs font-black tracking-wider text-orange-800">TANDA ORANYE</span>
                            <span class="mt-0.5 block text-xs text-slate-600">Hari Besar, Keagamaan &amp; Perayaan</span>
                        </div>
                    </div>
                </div>

                <div class="hero-fade-up reveal-item legend-card rounded-2xl border border-blue-200 bg-white p-5 shadow-sm" style="animation-delay: .16s;">
                    <span class="card-deco-circle-sm" style="background: #bfdbfe;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 14px; top: 12px; font-size: 13px; color: #2563eb;">✦</span>
                    <div class="relative z-10 flex items-center gap-3.5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xs font-black text-white shadow-sm">■</span>
                        <div>
                            <span class="block text-xs font-black tracking-wider text-blue-900">TANDA BIRU</span>
                            <span class="mt-0.5 block text-xs text-slate-600">Awal Semester, MPLS &amp; Pembagian Rapor</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HEADER SECTION & TAB SEMESTER -->
            <div class="mx-auto max-w-2xl text-center" style="margin-top: 4.5rem;">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                    Tahun Ajaran 2025/2026
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Agenda Bulanan Sekolah
                </h2>
                <p class="hero-fade-up reveal-item mt-3 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .16s;">
                    Pilih semester untuk melihat rincian kegiatan akademik, perayaan tematik, serta jadwal libur setiap bulan.
                </p>

                <div class="no-print hero-fade-up reveal-item mt-7 flex flex-wrap items-center justify-center gap-2.5" style="animation-delay: .22s;">
                    <button type="button" id="btn-sem-1" onclick="switchSemester(1)" class="sem-tab-btn is-active rounded-full border border-blue-200 bg-white px-6 py-2.5 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Semester Gasal (Juli – Des 2025)
                    </button>
                    <button type="button" id="btn-sem-2" onclick="switchSemester(2)" class="sem-tab-btn rounded-full border border-blue-200 bg-white px-6 py-2.5 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Semester Genap (Jan – Juni 2026)
                    </button>
                </div>
            </div>

            @php
                $semesterGasal = [
                    [
                        'bulan' => 'Juli 2025',
                        'label' => 'Semester Baru',
                        'deskripsi' => 'Awal tahun ajaran baru dan Masa Pengenalan Lingkungan Sekolah (MPLS).',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '1 – 12 Juli: Libur Akhir Semester Tahun Lalu'],
                            ['warna' => 'blue', 'teks' => '14 Juli: Hari Pertama Masuk Sekolah & MPLS'],
                            ['warna' => 'orange', 'teks' => '23 Juli: Peringatan Hari Anak Nasional'],
                        ],
                    ],
                    [
                        'bulan' => 'Agustus 2025',
                        'label' => 'Kemerdekaan RI',
                        'deskripsi' => 'Pawai semarak kemerdekaan dan lomba ketangkasan cilik.',
                        'agenda' => [
                            ['warna' => 'orange', 'teks' => '15 Agustus: Semarak Lomba Cilik Kemerdekaan'],
                            ['warna' => 'red', 'teks' => '17 Agustus: HUT Kemerdekaan RI Ke-80'],
                        ],
                    ],
                    [
                        'bulan' => 'September 2025',
                        'label' => 'Maulid Nabi',
                        'deskripsi' => 'Peringatan hari besar Islam dan evaluasi tengah semester.',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '5 September: Libur Nasional Maulid Nabi SAW'],
                            ['warna' => 'orange', 'teks' => '8 September: Pentas Kisah Tauladan Rasulullah'],
                            ['warna' => 'blue', 'teks' => '22 – 26 September: Evaluasi Tengah Semester'],
                        ],
                    ],
                    [
                        'bulan' => 'Oktober 2025',
                        'label' => 'Hari Santri',
                        'deskripsi' => 'Kegiatan manasik haji cilik dan pentas busana muslim.',
                        'agenda' => [
                            ['warna' => 'orange', 'teks' => '22 Oktober: Peringatan Hari Santri Nasional'],
                            ['warna' => 'orange', 'teks' => '25 Oktober: Peragaan Manasik Haji Cilik PAUD'],
                            ['warna' => 'orange', 'teks' => '28 Oktober: Hari Sumpah Pemuda'],
                        ],
                    ],
                    [
                        'bulan' => 'November 2025',
                        'label' => 'Pahlawan & Guru',
                        'deskripsi' => 'Eksplorasi tema profesi dan apresiasi pendidik bersama orang tua.',
                        'agenda' => [
                            ['warna' => 'orange', 'teks' => '10 November: Hari Pahlawan – Karnaval Profesi'],
                            ['warna' => 'orange', 'teks' => '25 November: Hari Guru Nasional & Apresiasi'],
                        ],
                    ],
                    [
                        'bulan' => 'Desember 2025',
                        'label' => 'Rapor & Libur',
                        'deskripsi' => 'Penyerahan buku rapor semester 1 dan libur semester gasal.',
                        'agenda' => [
                            ['warna' => 'blue', 'teks' => '19 Desember: Pembagian Rapor Semester 1'],
                            ['warna' => 'red', 'teks' => '22 – 31 Des: Libur Semester Gasal'],
                            ['warna' => 'red', 'teks' => '25 Desember: Libur Nasional Hari Raya Natal'],
                        ],
                    ],
                ];

                $semesterGenap = [
                    [
                        'bulan' => 'Januari 2026',
                        'label' => 'Awal Genap',
                        'deskripsi' => 'Awal masuk semester genap dan peringatan Isra Mi\'raj.',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '1 Januari: Libur Nasional Tahun Baru Masehi'],
                            ['warna' => 'blue', 'teks' => '5 Januari: Hari Pertama Masuk Semester Genap'],
                            ['warna' => 'red', 'teks' => '16 Januari: Libur Nasional Isra Mi\'raj Nabi SAW'],
                        ],
                    ],
                    [
                        'bulan' => 'Februari 2026',
                        'label' => 'Tarhib Ramadhan',
                        'deskripsi' => 'Kegiatan tarhib menyambut bulan suci Ramadhan 1447 H.',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '17 Februari: Libur Nasional Tahun Baru Imlek'],
                            ['warna' => 'orange', 'teks' => '18 Februari: Pawai Tarhib Ramadhan Cilik'],
                            ['warna' => 'red', 'teks' => '19 – 21 Feb: Libur Awal Puasa Ramadhan'],
                        ],
                    ],
                    [
                        'bulan' => 'Maret 2026',
                        'label' => 'Idul Fitri 1447 H',
                        'deskripsi' => 'Pesantren kilat PAUD, zakat fitrah, dan libur Idul Fitri.',
                        'agenda' => [
                            ['warna' => 'orange', 'teks' => '9 – 13 Maret: Pesantren Kilat Ramadhan PAUD'],
                            ['warna' => 'red', 'teks' => '19 – 20 Maret: Libur Nasional Idul Fitri'],
                            ['warna' => 'red', 'teks' => '21 – 28 Maret: Cuti Bersama Idul Fitri'],
                        ],
                    ],
                    [
                        'bulan' => 'April 2026',
                        'label' => 'Halal Bihalal',
                        'deskripsi' => 'Silaturahmi keluarga besar PAUD dan peringatan Hari Kartini.',
                        'agenda' => [
                            ['warna' => 'orange', 'teks' => '6 April: Halal Bihalal & Masuk Pasca Libur'],
                            ['warna' => 'orange', 'teks' => '21 April: Peringatan Hari Kartini – Pakaian Adat'],
                        ],
                    ],
                    [
                        'bulan' => 'Mei 2026',
                        'label' => 'Hardiknas & Kurban',
                        'deskripsi' => 'Pentas karya anak, Hari Pendidikan Nasional, dan Idul Adha.',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '1 Mei: Libur Nasional Hari Buruh'],
                            ['warna' => 'orange', 'teks' => '2 Mei: Hari Pendidikan Nasional'],
                            ['warna' => 'red', 'teks' => '27 Mei: Libur Nasional Idul Adha 1447 H'],
                        ],
                    ],
                    [
                        'bulan' => 'Juni 2026',
                        'label' => 'Akhirussanah',
                        'deskripsi' => 'Haflah akhirussanah, pembagian rapor genap, dan libur kenaikan kelas.',
                        'agenda' => [
                            ['warna' => 'red', 'teks' => '1 Juni: Libur Nasional Hari Lahir Pancasila'],
                            ['warna' => 'orange', 'teks' => '13 Juni: Haflah Akhirussanah & Wisuda TK'],
                            ['warna' => 'blue', 'teks' => '19 Juni: Pembagian Rapor Semester Genap'],
                            ['warna' => 'red', 'teks' => '22 Juni – 11 Juli: Libur Kenaikan Kelas'],
                        ],
                    ],
                ];

                $badgeAgenda = [
                    'red' => 'bg-red-50 text-red-700 border-red-100',
                    'orange' => 'bg-orange-50 text-orange-800 border-orange-100',
                    'blue' => 'bg-blue-50 text-blue-800 border-blue-100',
                ];
                $dotAgenda = [
                    'red' => 'bg-red-500',
                    'orange' => 'bg-orange-500',
                    'blue' => 'bg-blue-600',
                ];
            @endphp

            <!-- SEMESTER 1 (GASAL) -->
            <div id="semester-1" style="margin-top: 3rem;">
                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($semesterGasal as $idx => $item)
                        <article class="hero-fade-up reveal-item month-card flex flex-col justify-between rounded-3xl border border-blue-100 bg-white p-6 pb-10 shadow-md shadow-blue-950/5" style="animation-delay: {{ 0.06 * ($idx % 3) }}s;">
                            <span class="card-deco-circle-sm" style="background: #bfdbfe;"></span>
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 14px; font-size: 13px; color: #3b82f6;">✦</span>
                            <svg class="card-deco-wave" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0,13 C60,24 120,2 180,13 C240,24 300,3 360,13 L360,24 L0,24 Z" fill="#dbeafe" /></svg>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                                    <h3 class="text-lg font-black text-blue-950">{{ $item['bulan'] }}</h3>
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-extrabold text-blue-700">{{ $item['label'] }}</span>
                                </div>
                                <p class="mt-3 text-xs leading-6 text-slate-600">{{ $item['deskripsi'] }}</p>

                                <ul class="mt-4 space-y-2.5 text-xs">
                                    @foreach ($item['agenda'] as $ag)
                                        <li class="flex items-start gap-2.5 rounded-xl border p-2.5 font-semibold {{ $badgeAgenda[$ag['warna']] }}">
                                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $dotAgenda[$ag['warna']] }}"></span>
                                            <span>{{ $ag['teks'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- SEMESTER 2 (GENAP) -->
            <div id="semester-2" class="hidden" style="margin-top: 3rem;">
                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($semesterGenap as $idx => $item)
                        <article class="month-card flex flex-col justify-between rounded-3xl border border-orange-200 bg-white p-6 pb-10 shadow-md shadow-orange-950/5">
                            <span class="card-deco-circle-sm" style="background: #fed7aa;"></span>
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 14px; font-size: 13px; color: #fb923c;">✦</span>
                            <svg class="card-deco-wave" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0,13 C60,24 120,2 180,13 C240,24 300,3 360,13 L360,24 L0,24 Z" fill="#fed7aa" /></svg>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                                    <h3 class="text-lg font-black text-blue-950">{{ $item['bulan'] }}</h3>
                                    <span class="rounded-full bg-orange-50 px-3 py-1 text-[11px] font-extrabold text-orange-700">{{ $item['label'] }}</span>
                                </div>
                                <p class="mt-3 text-xs leading-6 text-slate-600">{{ $item['deskripsi'] }}</p>

                                <ul class="mt-4 space-y-2.5 text-xs">
                                    @foreach ($item['agenda'] as $ag)
                                        <li class="flex items-start gap-2.5 rounded-xl border p-2.5 font-semibold {{ $badgeAgenda[$ag['warna']] }}">
                                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $dotAgenda[$ag['warna']] }}"></span>
                                            <span>{{ $ag['teks'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- ================= TABEL RINGKASAN & NAVIGASI ================= -->
    <section class="relative overflow-hidden bg-white px-6 lg:px-8" style="padding-top: 5.5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="no-print twinkle pointer-events-none absolute hidden select-none xl:block" style="left: 3.2%; top: 20%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="no-print float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 3.2%; top: 22%; font-size: 19px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="hero-fade-up reveal-item panel-card rounded-3xl border border-blue-100 bg-[#FFFDFC] p-7 shadow-lg shadow-blue-950/5 sm:p-10">
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 pb-5 sm:flex-row sm:items-center">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-orange-600">Panduan Kategori</span>
                        <h3 class="mt-1 text-xl font-black text-blue-950 sm:text-2xl">Ringkasan Ketentuan Libur &amp; Perayaan</h3>
                    </div>
                    <p class="text-xs text-slate-500">Acuan resmi kegiatan belajar mengajar PAUD Haqqul Yaqin</p>
                </div>

                <div class="mt-6 overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b-2 border-slate-200 text-slate-600">
                                <th class="px-3 py-3.5 font-extrabold">Kategori</th>
                                <th class="px-3 py-3.5 font-extrabold">Tanda</th>
                                <th class="px-3 py-3.5 font-extrabold">Kegiatan Terkait</th>
                                <th class="px-3 py-3.5 font-extrabold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <tr class="transition hover:bg-red-50/40">
                                <td class="px-3 py-4 font-bold text-red-700">Libur Nasional</td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-black text-red-700">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span> Merah
                                    </span>
                                </td>
                                <td class="px-3 py-4 leading-6">HUT RI, Maulid Nabi, Natal, Tahun Baru, Idul Fitri, Idul Adha, Hari Buruh, Hari Lahir Pancasila.</td>
                                <td class="px-3 py-4 leading-6 text-slate-500">Kegiatan belajar di PAUD diliburkan penuh.</td>
                            </tr>
                            <tr class="transition hover:bg-red-50/40">
                                <td class="px-3 py-4 font-bold text-red-700">Libur Semester</td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1 text-xs font-black text-red-700">
                                        <span class="h-2 w-2 rounded-full bg-red-500"></span> Merah
                                    </span>
                                </td>
                                <td class="px-3 py-4 leading-6">Libur Semester Gasal (Desember) dan Libur Akhir Semester Genap (Juni – Juli).</td>
                                <td class="px-3 py-4 leading-6 text-slate-500">Masa istirahat siswa dan persiapan semester baru oleh dewan guru.</td>
                            </tr>
                            <tr class="transition hover:bg-orange-50/40">
                                <td class="px-3 py-4 font-bold text-orange-700">Hari Besar &amp; Perayaan</td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-100 px-3 py-1 text-xs font-black text-orange-700">
                                        <span class="h-2 w-2 rounded-full bg-orange-500"></span> Oranye
                                    </span>
                                </td>
                                <td class="px-3 py-4 leading-6">Hari Anak Nasional, Hari Santri, Manasik Cilik, Sumpah Pemuda, Hari Guru, Tarhib &amp; Pesantren Kilat Ramadhan, Hari Kartini, Hardiknas, Haflah Wisuda.</td>
                                <td class="px-3 py-4 leading-6 text-slate-500">Kegiatan tematik edukatif yang sarat nilai ibadah dan kebersamaan.</td>
                            </tr>
                            <tr class="transition hover:bg-blue-50/40">
                                <td class="px-3 py-4 font-bold text-blue-800">Agenda Akademik</td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-xs font-black text-blue-800">
                                        <span class="h-2 w-2 rounded-full bg-blue-600"></span> Biru
                                    </span>
                                </td>
                                <td class="px-3 py-4 leading-6">Hari Pertama Masuk &amp; MPLS, Evaluasi Tengah Semester, serta Pembagian Rapor Semester.</td>
                                <td class="px-3 py-4 leading-6 text-slate-500">Momentum awal adaptasi belajar dan pelaporan perkembangan anak kepada wali murid.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- NAVIGASI TERKAIT -->
            <div class="no-print hero-fade-up reveal-item mt-14 flex flex-col items-center justify-between gap-6 rounded-3xl border border-blue-100 bg-[#FFF8ED] p-8 text-center sm:flex-row sm:p-10 sm:text-left" style="animation-delay: .15s;">
                <div class="max-w-xl">
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Rangkaian Akademik</span>
                    <h3 class="mt-2 text-xl font-black text-blue-950">Lihat Kurikulum &amp; Jadwal Pelajaran Harian</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Pelajari perpaduan dua kurikulum utama serta rutinitas belajar harian siswa KB dan TK.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('akademik.kurikulum') }}" class="rounded-full border border-blue-200 bg-white px-5 py-3 text-xs font-extrabold text-blue-950 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 sm:text-sm">
                        Kurikulum PAUD
                    </a>
                    <a href="{{ route('akademik.jadwal') }}" class="rounded-full px-6 py-3 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:text-sm" style="background: linear-gradient(135deg, #245477, #12304a);">
                        Jadwal Pelajaran →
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
                <a href="{{ route('akademik.kurikulum') }}" class="transition hover:text-orange-300">Kurikulum</a>
                <a href="{{ route('akademik.kalender') }}" class="transition hover:text-orange-300">Kalender Pendidikan</a>
                <a href="{{ route('akademik.jadwal') }}" class="transition hover:text-orange-300">Jadwal Pelajaran</a>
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
    function switchSemester(sem) {
        const s1 = document.getElementById('semester-1');
        const s2 = document.getElementById('semester-2');
        const b1 = document.getElementById('btn-sem-1');
        const b2 = document.getElementById('btn-sem-2');

        if (sem === 1) {
            s1.classList.remove('hidden');
            s2.classList.add('hidden');
            b1.classList.add('is-active');
            b2.classList.remove('is-active');
        } else {
            s1.classList.add('hidden');
            s2.classList.remove('hidden');
            b2.classList.add('is-active');
            b1.classList.remove('is-active');
        }
    }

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
