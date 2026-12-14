@extends('layouts.app')

@section('title', 'Kurikulum | PAUD Haqqul Yaqin')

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

    .curriculum-card {
        position: relative;
        overflow: hidden;
        transition: transform 400ms cubic-bezier(.22, 1, .36, 1), box-shadow 400ms ease, border-color 300ms ease;
    }

    .curriculum-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 22px 44px rgba(30, 64, 120, .10);
    }

    .curriculum-card .curr-icon {
        transition: transform 350ms cubic-bezier(.22, 1, .36, 1);
    }

    .curriculum-card:hover .curr-icon {
        transform: scale(1.1) rotate(-5deg);
    }

    .card-deco-circle {
        position: absolute;
        right: -42px;
        top: -42px;
        width: 135px;
        height: 135px;
        border-radius: 9999px;
        opacity: .5;
        transition: transform 600ms cubic-bezier(.22, 1, .36, 1);
        pointer-events: none;
    }

    .curriculum-card:hover .card-deco-circle {
        transform: scale(1.28);
    }

    .card-deco-wave {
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

    .feature-photo {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 3;
    }

    .feature-photo img {
        transition: transform 700ms cubic-bezier(.22, 1, .36, 1);
    }

    .feature-photo:hover img {
        transform: scale(1.05);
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
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center gap-3 rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Kurikulum</a>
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
    <!-- ================= HERO KURIKULUM ================= -->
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
                    <span>★</span> Kurikulum Pembelajaran Terpadu
                </div>

                <h1 class="hero-fade-up reveal-item mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl" style="animation-delay: .12s;">
                    Kurikulum PAUD <br>
                    <span class="text-orange-400">Haqqul Yaqin</span>
                </h1>

                <p class="hero-fade-up reveal-item mt-5 text-base leading-relaxed text-blue-100 sm:text-lg" style="animation-delay: .22s;">
                    PAUD Haqqul Yaqin mengintegrasikan <strong>2 Kurikulum Utama</strong>: Kurikulum Nasional dan Kurikulum Agama Islam. Perpaduan ini membina kecerdasan kognitif, motorik, sosial-emosional, sekaligus menegakkan fondasi aqidah, akhlak mulia, dan kecintaan pada Al-Qur'an sejak usia dini.
                </p>

                <div class="hero-fade-up reveal-item mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90" style="animation-delay: .32s;">
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Kurikulum Nasional
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Kurikulum Agama Islam
                    </span>
                    <span class="hero-chip inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span> Pendekatan Bermain Bermakna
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

    <!-- ================= PENGANTAR INTEGRASI 2 KURIKULUM ================= -->
    <section class="relative overflow-hidden bg-[#FFF8ED] px-6 lg:px-8" style="padding-top: 5rem; padding-bottom: 6.5rem;">
        <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none xl:block" style="left: 3.5%; top: 16%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="left: 2.5%; bottom: 20%; font-size: 14px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="right: 3.5%; top: 18%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.8%; bottom: 22%; font-size: 15px; color: #fb923c;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="mx-auto max-w-3xl text-center">
                <span class="hero-fade-up reveal-item inline-block rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                    Dua Kurikulum Terpadu
                </span>
                <h2 class="hero-fade-up reveal-item mt-4 text-2xl font-black text-blue-950 sm:text-4xl" style="animation-delay: .1s;">
                    Membina Generasi yang Cerdas, Terampil, dan Berkarakter Qur'ani
                </h2>
                <p class="hero-fade-up reveal-item mt-4 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .18s;">
                    Di PAUD Haqqul Yaqin, anak tidak sekadar belajar membaca atau berhitung, melainkan tumbuh secara utuh melalui perpaduan standar pendidikan anak usia dini nasional dengan nilai-nilai agama Islam yang diterapkan secara hangat, menyenangkan, dan aplikatif.
                </p>
            </div>

            <!-- DUA CARD KURIKULUM UTAMA -->
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:gap-10" style="margin-top: 3.5rem;">

                <!-- 1. KURIKULUM NASIONAL -->
                <div class="hero-fade-up reveal-item curriculum-card flex flex-col justify-between rounded-3xl border border-blue-100 bg-white p-8 pb-12 shadow-lg shadow-blue-950/5 sm:p-10 sm:pb-14" style="animation-delay: .12s;">
                    <span class="card-deco-circle" style="background: #bfdbfe;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 28px; top: 22px; font-size: 18px; color: #3b82f6; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 64px; top: 52px; font-size: 11px; color: #3b82f6; z-index: 3;">✦</span>
                    <svg class="card-deco-wave" viewBox="0 0 400 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,15 C70,28 130,2 200,15 C270,28 330,4 400,15 L400,28 L0,28 Z" fill="#bfdbfe" /></svg>

                    <div class="relative z-10">
                        <div class="flex items-center gap-4">
                            <span class="curr-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 shadow-sm">
                                <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-blue-700">Kurikulum 01</span>
                                <h3 class="text-2xl font-black text-blue-950">Kurikulum Nasional</h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            Mengikuti standar kurikulum anak usia dini resmi Kemendikdasmen (Kurikulum Merdeka PAUD) yang berfokus pada tahapan perkembangan anak usia 2–6 tahun melalui pembelajaran berbasis aktivitas, eksplorasi, dan bermain aktif.
                        </p>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Capaian &amp; Fokus Pembelajaran:</h4>
                            <ul class="mt-4 space-y-3.5 text-sm text-slate-700">
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Nilai Agama &amp; Budi Pekerti:</strong> Mengenal ciptaan Tuhan, menghormati sesama, dan menjaga lingkungan sekitar.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Jati Diri &amp; Kemandirian:</strong> Pengenalan emosi, disiplin diri, motorik kasar/halus, dan interaksi sosial positif.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Dasar Literasi &amp; STEAM:</strong> Keterampilan berbahasa, numerasi dasar, sains sederhana, seni, dan kreativitas bereksplorasi.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Projek Penguatan Karakter:</strong> Belajar kolaboratif yang kontekstual dengan kehidupan sehari-hari anak.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative z-10 mt-8 rounded-2xl bg-blue-50/80 p-4 text-xs font-medium leading-6 text-blue-900">
                        Dipantau dan dievaluasi berkala melalui laporan perkembangan anak (rapor semester) sesuai ketentuan dinas pendidikan.
                    </div>
                </div>

                <!-- 2. KURIKULUM AGAMA -->
                <div class="hero-fade-up reveal-item curriculum-card flex flex-col justify-between rounded-3xl border border-orange-200 bg-white p-8 pb-12 shadow-lg shadow-orange-950/5 sm:p-10 sm:pb-14" style="animation-delay: .22s;">
                    <span class="card-deco-circle" style="background: #fed7aa;"></span>
                    <span class="twinkle pointer-events-none absolute" style="right: 28px; top: 22px; font-size: 18px; color: #fb923c; z-index: 3;">✦</span>
                    <span class="twinkle-delay pointer-events-none absolute" style="right: 64px; top: 52px; font-size: 11px; color: #fb923c; z-index: 3;">✦</span>
                    <svg class="card-deco-wave" viewBox="0 0 400 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,15 C70,28 130,2 200,15 C270,28 330,4 400,15 L400,28 L0,28 Z" fill="#fed7aa" /></svg>

                    <div class="relative z-10">
                        <div class="flex items-center gap-4">
                            <span class="curr-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600 shadow-sm">
                                <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                    <path d="M12 3l2.2 4.5 5 .7-3.6 3.5.85 5L12 14.35 7.55 16.7l.85-5L4.8 8.2l5-.7L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div>
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">Kurikulum 02</span>
                                <h3 class="text-2xl font-black text-blue-950">Kurikulum Agama Islam</h3>
                            </div>
                        </div>

                        <p class="mt-4 text-sm leading-7 text-slate-600">
                            Kurikulum kekhasan Yayasan Hidayatullah Haqqul Yaqin yang menanamkan akidah salimah, pembiasaan ibadah praktis, adab islami, serta hafalan surat-surat pendek sejak usia dini dengan metode kasih sayang.
                        </p>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Materi &amp; Pembiasaan Islami:</h4>
                            <ul class="mt-4 space-y-3.5 text-sm text-slate-700">
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Tahfidz &amp; Tahsin Cilik:</strong> Bimbingan membaca Hijaiyah (metode ramah anak) dan hafalan surat-surat pendek Juz 30.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Doa Harian &amp; Hadits Pilihan:</strong> Doa sebelum dan sesudah beraktivitas, doa kedua orang tua, serta hadits adab &amp; kasih sayang.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Praktik Ibadah Terbimbing:</strong> Wudhu sederhana, sholat dhuha bersama secara bertahap, dan infaq Jumat berkah.</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Kisah Para Nabi &amp; Adab:</strong> Meneladani akhlak Rasulullah SAW, rasa hormat kepada orang tua, serta saling menyayangi kawan.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="relative z-10 mt-8 rounded-2xl bg-orange-50/80 p-4 text-xs font-medium leading-6 text-orange-950">
                        Disajikan lewat lagu islami, bercerita interaktif, dan praktik langsung yang menyenangkan tanpa paksaan.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= IMPLEMENTASI DALAM KELAS ================= -->
    <section class="relative overflow-hidden bg-white px-6 lg:px-8" style="padding-top: 6rem; padding-bottom: 6rem;">
        <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none xl:block" style="left: 3.2%; top: 18%; font-size: 18px; color: #60a5fa;">✦</span>
        <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none xl:block" style="right: 3.2%; top: 22%; font-size: 19px; color: #fb923c;">✦</span>
        <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none xl:block" style="right: 2.5%; bottom: 20%; font-size: 13px; color: #60a5fa;">✦</span>
        <div class="mx-auto max-w-6xl">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">
                <div class="hero-fade-up reveal-item lg:col-span-5">
                    <div class="feature-photo mx-auto w-full max-w-md rounded-3xl shadow-2xl ring-1 ring-blue-100 lg:max-w-none">
                        <img
                            src="{{ asset('images/famget.jpg') }}"
                            alt="Kegiatan Belajar dan Kebersamaan Siswa PAUD"
                            class="h-full w-full object-cover object-center">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-950/85 via-blue-950/20 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 text-white">
                            <span class="rounded-lg bg-orange-500 px-3 py-1 text-xs font-bold uppercase tracking-wider">Suasana Belajar</span>
                            <h4 class="mt-2.5 text-lg font-bold leading-snug">Belajar Melalui Bermain (Play-Based Learning)</h4>
                            <p class="mt-1.5 text-xs leading-relaxed text-blue-100">Kombinasi eksplorasi dunia nyata dan bimbingan nilai Islami yang hangat setiap hari.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <span class="hero-fade-up reveal-item text-xs font-black uppercase tracking-wider text-orange-600">Penerapan Sehari-Hari</span>
                    <h2 class="hero-fade-up reveal-item mt-2 text-2xl font-black text-blue-950 sm:text-3xl" style="animation-delay: .1s;">Bagaimana Kedua Kurikulum Diterapkan?</h2>
                    <p class="hero-fade-up reveal-item mt-4 text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .18s;">
                        Kedua kurikulum tidak diajarkan secara terpisah atau memberatkan anak, melainkan dirajut dalam rutinitas harian yang mengalir alami:
                    </p>

                    <div class="mt-8 space-y-5">
                        <div class="hero-fade-up reveal-item group relative overflow-hidden flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-5 transition duration-300 hover:-translate-y-1 hover:border-orange-200 hover:shadow-md" style="animation-delay: .22s;">
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 12px; font-size: 14px; color: #fb923c;">✦</span>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500 font-black text-white shadow-sm transition duration-300 group-hover:scale-110 group-hover:-rotate-3">
                                1
                            </span>
                            <div>
                                <h4 class="text-sm font-extrabold text-blue-950 sm:text-base">Penyambutan &amp; Pembiasaan Pagi (Islamic Morning Circle)</h4>
                                <p class="mt-1.5 text-xs leading-6 text-slate-600 sm:text-sm">Salam, senyum, sapa, hafalan doa pendek, muroja'ah surat juz 30, dan sholat dhuha ringan.</p>
                            </div>
                        </div>

                        <div class="hero-fade-up reveal-item group relative overflow-hidden flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-5 transition duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md" style="animation-delay: .3s;">
                            <span class="twinkle-delay pointer-events-none absolute" style="right: 16px; top: 12px; font-size: 14px; color: #3b82f6;">✦</span>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 font-black text-white shadow-sm transition duration-300 group-hover:scale-110 group-hover:-rotate-3">
                                2
                            </span>
                            <div>
                                <h4 class="text-sm font-extrabold text-blue-950 sm:text-base">Sentra Eksplorasi Kurikulum Nasional</h4>
                                <p class="mt-1.5 text-xs leading-6 text-slate-600 sm:text-sm">Kegiatan motorik, pengenalan bentuk, angka, sains sederhana, gerak &amp; lagu, serta melukis atau menyusun balok.</p>
                            </div>
                        </div>

                        <div class="hero-fade-up reveal-item group relative overflow-hidden flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-5 transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md" style="animation-delay: .38s;">
                            <span class="twinkle pointer-events-none absolute" style="right: 16px; top: 12px; font-size: 14px; color: #10b981;">✦</span>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-600 font-black text-white shadow-sm transition duration-300 group-hover:scale-110 group-hover:-rotate-3">
                                3
                            </span>
                            <div>
                                <h4 class="text-sm font-extrabold text-blue-950 sm:text-base">Makan Bersama Beradab &amp; Refleksi Cerita</h4>
                                <p class="mt-1.5 text-xs leading-6 text-slate-600 sm:text-sm">Mencuci tangan tertib, berdoa makan, adab tangan kanan, berbagi dengan teman, dan penutupan dengan kisah teladan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NAVIGASI TERKAIT -->
            <div class="hero-fade-up reveal-item mt-16 flex flex-col items-center justify-between gap-6 rounded-3xl border border-blue-100 bg-[#FFF8ED] p-8 text-center sm:flex-row sm:p-10 sm:text-left" style="animation-delay: .2s;">
                <div class="max-w-xl">
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Informasi Akademik Lainnya</span>
                    <h3 class="mt-2 text-xl font-black text-blue-950">Lihat Kalender Pendidikan &amp; Jadwal Pelajaran</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Ketahui jadwal belajar mingguan KB &amp; TK serta agenda kegiatan tahunan PAUD Haqqul Yaqin.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('akademik.kalender') }}" class="rounded-full border border-blue-200 bg-white px-5 py-3 text-xs font-extrabold text-blue-950 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-400 sm:text-sm">
                        Kalender Pendidikan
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
