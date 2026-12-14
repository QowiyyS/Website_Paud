@extends('layouts.app')

@section('title', 'Jadwal Pelajaran | PAUD Haqqul Yaqin')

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

    .rhythm-card,
    .day-card {
        position: relative;
        overflow: hidden;
        transition: transform 380ms cubic-bezier(.22, 1, .36, 1), box-shadow 380ms ease, border-color 300ms ease;
    }

    .rhythm-card:hover,
    .day-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 20px 42px rgba(30, 64, 120, .10);
        border-color: rgba(251, 146, 60, .55);
    }

    .rhythm-card .rhythm-badge,
    .day-card .day-badge {
        transition: transform 350ms cubic-bezier(.22, 1, .36, 1);
    }

    .rhythm-card:hover .rhythm-badge,
    .day-card:hover .day-badge {
        transform: scale(1.08) rotate(-4deg);
    }

    .card-deco-circle-sm {
        position: absolute;
        right: -24px;
        top: -24px;
        width: 78px;
        height: 78px;
        border-radius: 9999px;
        opacity: .45;
        transition: transform 550ms cubic-bezier(.22, 1, .36, 1);
        pointer-events: none;
    }

    .rhythm-card:hover .card-deco-circle-sm,
    .day-card:hover .card-deco-circle-sm {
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

    .jenjang-tab-btn {
        transition: all 220ms ease;
    }

    .jenjang-tab-btn.is-active {
        background: linear-gradient(135deg, #1e3a8a, #245477);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(30, 58, 138, .22);
        border-color: transparent;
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
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" class="flex items-center gap-3 rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Jadwal Pelajaran</a>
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
    <!-- ================= HERO JADWAL PELAJARAN ================= -->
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
                    <span>★</span> Rutinitas &amp; Waktu Belajar
                </div>

                <h1 class="hero-fade-up reveal-item mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl" style="animation-delay: .12s;">
                    Jadwal Pelajaran <br>
                    <span class="text-orange-400">PAUD Haqqul Yaqin</span>
                </h1>

                <p class="hero-fade-up reveal-item mt-5 text-base leading-relaxed text-blue-100 sm:text-lg" style="animation-delay: .22s;">
                    Susunan aktivitas harian dan tema mingguan untuk jenjang <strong>Kelompok Bermain (KB)</strong> serta <strong>Taman Kanak-Kanak (TK)</strong> yang dirancang seimbang antara ibadah, eksplorasi, dan bermain ceria.
                </p>

                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90" style="animation-delay: .32s;">
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Senin – Jumat
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> 07.30 – 11.30 WIB
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span> Jenjang KB &amp; TK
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

    <!-- ================= ALUR KEGIATAN HARIAN ================= -->
    <section class="relative overflow-hidden bg-[#FFF8ED] px-6 lg:px-8" style="padding-top: 5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="left: 3.5%; top: 18%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="left: 2.5%; bottom: 22%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="right: 3.5%; top: 16%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.8%; bottom: 20%; font-size: 15px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-2xl text-center">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                    Alur Harian Siswa
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Rangkaian Waktu Belajar Sehari-Hari
                </h2>
                <p class="hero-fade-up reveal-item mt-3 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .18s;">
                    Setiap hari dibagi ke dalam empat sesi menyenangkan agar anak tetap fokus, nyaman, dan tidak mudah lelah.
                </p>
            </div>

            @php
                $alurHarian = [
                    [
                        'waktu' => '07.30 – 08.15 WIB',
                        'judul' => 'Penyambutan & Islamic Morning Circle',
                        'deskripsi' => 'Senyum-salam-sapa di gerbang, baris ceria, ikrar pagi, muroja\'ah surat pendek Juz 30, doa harian, dan praktik sholat dhuha terbimbing.',
                        'badgeBg' => 'bg-orange-500',
                        'circle' => '#fed7aa',
                        'star' => '#fb923c',
                    ],
                    [
                        'waktu' => '08.15 – 09.45 WIB',
                        'judul' => 'Kegiatan Inti & Eksplorasi Sentra',
                        'deskripsi' => 'Pembelajaran tematik Kurikulum Merdeka PAUD: literasi awal, numerasi ceria, sains sederhana, motorik halus, seni kreatif, dan tahsin Hijaiyah.',
                        'badgeBg' => 'bg-blue-700',
                        'circle' => '#bfdbfe',
                        'star' => '#3b82f6',
                    ],
                    [
                        'waktu' => '09.45 – 10.30 WIB',
                        'judul' => 'Istirahat, Bekal Sehat & Bermain',
                        'deskripsi' => 'Cuci tangan tertib, doa sebelum & sesudah makan, adab makan bersama teman, dilanjutkan bermain bebas terarah di area bermain.',
                        'badgeBg' => 'bg-emerald-600',
                        'circle' => '#a7f3d0',
                        'star' => '#10b981',
                    ],
                    [
                        'waktu' => '10.30 – 11.30 WIB',
                        'judul' => 'Refleksi Cerita, Doa & Penjemputan',
                        'deskripsi' => 'Mengulas pengalaman belajar hari itu, kisah teladan Nabi & sahabat, merapikan perlengkapan pribadi, doa penutup majelis, dan penjemputan.',
                        'badgeBg' => 'bg-amber-500',
                        'circle' => '#fde68a',
                        'star' => '#f59e0b',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:gap-8" style="margin-top: 3.5rem;">
                @foreach ($alurHarian as $idx => $sesi)
                    <div class="hero-fade-up reveal-item rhythm-card rounded-3xl border border-blue-100 bg-white p-7 pb-11 shadow-md shadow-blue-950/5 sm:p-8 sm:pb-12" style="animation-delay: {{ 0.1 + ($idx * 0.08) }}s;">
                        <span class="card-deco-circle-sm" style="background: {{ $sesi['circle'] }};"></span>
                        <span class="twinkle pointer-events-none absolute" style="right: 22px; top: 18px; font-size: 16px; color: {{ $sesi['star'] }}; z-index: 3;">✦</span>
                        <svg class="card-deco-wave" viewBox="0 0 400 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0,13 C70,24 130,2 200,13 C270,24 330,4 400,13 L400,24 L0,24 Z" fill="{{ $sesi['circle'] }}" /></svg>

                        <div class="relative z-10 flex items-start gap-5">
                            <span class="rhythm-badge flex shrink-0 items-center justify-center rounded-2xl text-lg font-black text-white shadow-md {{ $sesi['badgeBg'] }}" style="width: 50px; height: 50px;">
                                {{ $idx + 1 }}
                            </span>
                            <div>
                                <span class="inline-block rounded-full bg-slate-100 px-3 py-1 text-[11px] font-extrabold text-blue-900">
                                    {{ $sesi['waktu'] }}
                                </span>
                                <h3 class="mt-2 text-lg font-black text-blue-950">{{ $sesi['judul'] }}</h3>
                                <p class="mt-2 text-sm leading-7 text-slate-600">{{ $sesi['deskripsi'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= JADWAL MINGGUAN KB & TK ================= -->
    <section class="relative overflow-hidden bg-white px-6 lg:px-8" style="padding-top: 5.5rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="left: 3.5%; top: 16%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="left: 2.6%; bottom: 24%; font-size: 14px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="right: 3.5%; top: 18%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.8%; bottom: 22%; font-size: 13px; color: #60a5fa;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-2xl text-center">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-blue-50 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-blue-700">
                    Jadwal Mingguan
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Fokus Kegiatan Senin – Jumat
                </h2>
                <p class="hero-fade-up reveal-item mt-3 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .16s;">
                    Pilih jenjang untuk melihat rincian fokus pembelajaran mingguan, pembiasaan ibadah, dan ketentuan seragam harian.
                </p>

                <div class="hero-fade-up reveal-item mt-7 flex flex-wrap items-center justify-center gap-2.5" style="animation-delay: .22s;">
                    <button type="button" id="btn-jenjang-kb" onclick="switchJenjang('kb')" class="jenjang-tab-btn is-active rounded-full border border-blue-200 bg-white px-6 py-2.5 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Kelompok Bermain (KB • Usia 2–4 Tahun)
                    </button>
                    <button type="button" id="btn-jenjang-tk" onclick="switchJenjang('tk')" class="jenjang-tab-btn rounded-full border border-blue-200 bg-white px-6 py-2.5 text-xs font-extrabold text-blue-950 hover:border-orange-300">
                        Taman Kanak-Kanak (TK • Usia 4–6 Tahun)
                    </button>
                </div>
            </div>

            @php
                $jadwalKb = [
                    [
                        'hari' => 'Senin',
                        'jam' => '07.30 – 11.00 WIB',
                        'fokus' => 'Pengenalan Diri & Bahasa Ceria',
                        'kegiatan' => ['Upacara/apel pagi ramah anak & doa harian', 'Bercerita bergambar & kosakata baru', 'Mengenal huruf Hijaiyah melalui lagu'],
                        'seragam' => 'Seragam Nasional / Biru Putih',
                    ],
                    [
                        'hari' => 'Selasa',
                        'jam' => '07.30 – 11.00 WIB',
                        'fokus' => 'Sensorik, Motorik & Eksplorasi',
                        'kegiatan' => ['Senam irama ceria & motorik kasar', 'Bermain warna, bentuk, dan menyusun balok', 'Hafalan surat pendek Juz 30'],
                        'seragam' => 'Seragam Identitas Sekolah',
                    ],
                    [
                        'hari' => 'Rabu',
                        'jam' => '07.30 – 11.00 WIB',
                        'fokus' => 'Sains Sederhana & Alam Sekitar',
                        'kegiatan' => ['Mengamati tanaman, air, dan benda sekitar', 'Melatih kemandirian & kerapian diri', 'Hadits pilihan tentang kebersihan & kasih sayang'],
                        'seragam' => 'Seragam Batik Sekolah',
                    ],
                    [
                        'hari' => 'Kamis',
                        'jam' => '07.30 – 11.00 WIB',
                        'fokus' => 'Seni Kreatif & Musik Anak',
                        'kegiatan' => ['Mewarnai, menempel kolase, & kerajinan tangan', 'Gerak lagu edukatif & sosialisasi teman', 'Kisah teladan Nabi & Rasul'],
                        'seragam' => 'Seragam Olahraga / Bebas Rapi Sopan',
                    ],
                    [
                        'hari' => 'Jumat',
                        'jam' => '07.30 – 10.30 WIB',
                        'fokus' => 'Jumat Berkah & Praktik Ibadah',
                        'kegiatan' => ['Praktik wudhu & sholat dhuha berjamaah', 'Pembiasaan sedekah / infaq Jumat berkah', 'Makan sehat bersama & evaluasi mingguan'],
                        'seragam' => 'Busana Muslim / Muslimah',
                    ],
                ];

                $jadwalTk = [
                    [
                        'hari' => 'Senin',
                        'jam' => '07.30 – 11.30 WIB',
                        'fokus' => 'Literasi Awal & Cinta Tanah Air',
                        'kegiatan' => ['Upacara bendera cilik & ikrar Pelajar Pancasila', 'Pengenalan keaksaraan awal & bercerita mandiri', 'Tahsin Iqra / Hijaiyah per anak'],
                        'seragam' => 'Seragam Nasional / Biru Putih',
                    ],
                    [
                        'hari' => 'Selasa',
                        'jam' => '07.30 – 11.30 WIB',
                        'fokus' => 'Numerasi & Logika Bermain',
                        'kegiatan' => ['Mengenal angka, pola, ukuran, dan berhitung benda', 'Permainan konstruktif & pemecahan masalah', 'Tahfidz surat pendek Juz 30 & doa harian'],
                        'seragam' => 'Seragam Identitas Sekolah',
                    ],
                    [
                        'hari' => 'Rabu',
                        'jam' => '07.30 – 11.30 WIB',
                        'fokus' => 'STEAM & Projek Karakter (P5)',
                        'kegiatan' => ['Eksperimen sains ramah anak & pengenalan lingkungan', 'Kerja kelompok projek karakter & kemandirian', 'Adab terhadap orang tua, guru, dan teman'],
                        'seragam' => 'Seragam Batik Sekolah',
                    ],
                    [
                        'hari' => 'Kamis',
                        'jam' => '07.30 – 11.30 WIB',
                        'fokus' => 'Olahraga, Motorik & Seni Karya',
                        'kegiatan' => ['Senam sehat, ketangkasan fisik, & permainan luar ruang', 'Melukis, melipat origami, dan ekspresi seni', 'Tahsin Hijaiyah & kisah sahabat Nabi'],
                        'seragam' => 'Seragam Olahraga',
                    ],
                    [
                        'hari' => 'Jumat',
                        'jam' => '07.30 – 11.00 WIB',
                        'fokus' => 'Jumat Berkah, Ibadah & Siroh',
                        'kegiatan' => ['Praktik wudhu tertib & sholat berjamaah', 'Infaq Jumat, muroja\'ah bersama, & doa kedua orang tua', 'Makan bekal sehat bersama & refleksi pekanan'],
                        'seragam' => 'Busana Muslim / Muslimah',
                    ],
                ];
            @endphp

            <!-- PANEL KB -->
            <div id="panel-kb" style="margin-top: 3.25rem;">
                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($jadwalKb as $idx => $hari)
                        <article class="hero-fade-up reveal-item day-card flex flex-col justify-between rounded-3xl border border-orange-200 bg-[#FFFDFC] p-6 pb-11 shadow-md shadow-orange-950/5" style="animation-delay: {{ 0.07 * ($idx % 3) }}s;">
                            <span class="card-deco-circle-sm" style="background: #fed7aa;"></span>
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 14px; font-size: 13px; color: #fb923c;">✦</span>
                            <svg class="card-deco-wave" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0,13 C60,24 120,2 180,13 C240,24 300,3 360,13 L360,24 L0,24 Z" fill="#fed7aa" /></svg>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                                    <span class="day-badge inline-flex items-center rounded-xl bg-orange-500 px-3.5 py-1.5 text-xs font-black text-white shadow-sm">
                                        {{ $hari['hari'] }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500">{{ $hari['jam'] }}</span>
                                </div>

                                <h3 class="mt-4 text-base font-black text-blue-950">{{ $hari['fokus'] }}</h3>

                                <ul class="mt-3.5 space-y-2 text-xs leading-5 text-slate-600">
                                    @foreach ($hari['kegiatan'] as $keg)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                                            <span>{{ $keg }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="relative z-10 mt-5 rounded-xl bg-orange-50/80 px-3.5 py-2 text-[11px] font-bold text-orange-800">
                                Seragam: {{ $hari['seragam'] }}
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- PANEL TK -->
            <div id="panel-tk" class="hidden" style="margin-top: 3.25rem;">
                <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($jadwalTk as $idx => $hari)
                        <article class="day-card flex flex-col justify-between rounded-3xl border border-blue-200 bg-[#FFFDFC] p-6 pb-11 shadow-md shadow-blue-950/5">
                            <span class="card-deco-circle-sm" style="background: #bfdbfe;"></span>
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 14px; font-size: 13px; color: #3b82f6;">✦</span>
                            <svg class="card-deco-wave" viewBox="0 0 360 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0,13 C60,24 120,2 180,13 C240,24 300,3 360,13 L360,24 L0,24 Z" fill="#dbeafe" /></svg>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3.5">
                                    <span class="day-badge inline-flex items-center rounded-xl bg-blue-700 px-3.5 py-1.5 text-xs font-black text-white shadow-sm">
                                        {{ $hari['hari'] }}
                                    </span>
                                    <span class="text-xs font-bold text-slate-500">{{ $hari['jam'] }}</span>
                                </div>

                                <h3 class="mt-4 text-base font-black text-blue-950">{{ $hari['fokus'] }}</h3>

                                <ul class="mt-3.5 space-y-2 text-xs leading-5 text-slate-600">
                                    @foreach ($hari['kegiatan'] as $keg)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600"></span>
                                            <span>{{ $keg }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="relative z-10 mt-5 rounded-xl bg-blue-50/80 px-3.5 py-2 text-[11px] font-bold text-blue-800">
                                Seragam: {{ $hari['seragam'] }}
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- NAVIGASI TERKAIT -->
            <div class="hero-fade-up reveal-item mt-16 flex flex-col items-center justify-between gap-6 rounded-3xl border border-orange-200 bg-gradient-to-r from-[#FFF8ED] via-white to-blue-50/70 p-8 text-center shadow-md sm:flex-row sm:p-10 sm:text-left" style="animation-delay: .18s;">
                <div class="max-w-xl">
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Siap Bergabung Bersama Kami?</span>
                    <h3 class="mt-2 text-xl font-black text-blue-950 sm:text-2xl">Daftarkan Buah Hati Anda di PAUD Haqqul Yaqin</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Lihat panduan kurikulum lengkap atau langsung isi formulir pendaftaran siswa baru secara online.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('akademik.kurikulum') }}" class="rounded-full border border-blue-200 bg-white px-5 py-3 text-xs font-extrabold text-blue-950 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 sm:text-sm">
                        Lihat Kurikulum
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
    function switchJenjang(jenjang) {
        const kb = document.getElementById('panel-kb');
        const tk = document.getElementById('panel-tk');
        const bKb = document.getElementById('btn-jenjang-kb');
        const bTk = document.getElementById('btn-jenjang-tk');

        if (jenjang === 'kb') {
            kb.classList.remove('hidden');
            tk.classList.add('hidden');
            bKb.classList.add('is-active');
            bTk.classList.remove('is-active');
        } else {
            kb.classList.add('hidden');
            tk.classList.remove('hidden');
            bTk.classList.add('is-active');
            bKb.classList.remove('is-active');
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
