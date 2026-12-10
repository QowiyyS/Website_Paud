@extends('layouts.app')

@section('title', 'Kalender Pendidikan | PAUD Haqqul Yaqin')

@section('content')

<style>
    .nav-dropdown {
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
        transform: translateY(6px);
        transition: opacity 180ms ease, transform 180ms ease, visibility 180ms ease;
    }

    .group:hover > .nav-dropdown,
    .group:focus-within > .nav-dropdown {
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

    /* TANGGAL KHUSUS */
    .cal-day-red {
        background-color: #fee2e2;
        color: #b91c1c;
        font-weight: 800;
        border: 1px solid #fca5a5;
    }

    .cal-day-orange {
        background-color: #ffedd5;
        color: #c2410c;
        font-weight: 800;
        border: 1px solid #fdba74;
    }

    .cal-day-blue {
        background-color: #dbeafe;
        color: #1d4ed8;
        font-weight: 800;
        border: 1px solid #93c5fd;
    }

    @media print {
        header, footer, .no-print {
            display: none !important;
        }
        body {
            background: white !important;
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

            <div class="group relative" tabindex="0">
                <a href="{{ route('landing') }}#tentang" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Profil</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#tentang" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Profil Sekolah</a>
                    <a href="{{ route('landing') }}#tentang" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('landing') }}#tentang" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Visi &amp; Misi</a>
                    <a href="{{ route('landing') }}#tentang" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">GTK</a>
                </div>
            </div>

            <div class="group relative" tabindex="0">
                <a href="{{ route('akademik.kalender') }}" class="nav-menu-link flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100">Akademik</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="block rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Kalender Pendidikan</a>
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Jadwal Pelajaran</a>
                </div>
            </div>

            <div class="group relative" tabindex="0">
                <a href="{{ route('landing') }}#program" class="nav-menu-link flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700">Kegiatan</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Program Sekolah</a>
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Pengumuman</a>
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Galeri Kegiatan</a>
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
                    <span class="text-base">●</span>
                    Daftar SPMB
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2.5 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:px-5 sm:text-sm" style="background: linear-gradient(135deg, #245477, #12304a); box-shadow: 0 8px 18px rgba(18, 48, 74, .25);">
                    Masuk
                </a>
            @endauth
        </div>
    </nav>
</header>

<main class="bg-[#FFF8ED] pb-20">

    <!-- ================= HEADER KALENDER ================= -->
    <section class="relative isolate overflow-hidden bg-blue-900 py-14 text-white sm:py-16">
        <div class="absolute inset-0 z-0 opacity-20">
            <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Background" class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-blue-950 via-blue-900/90 to-blue-950"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-orange-300 backdrop-blur-md">
                        📅 Agenda &amp; Waktu Pembelajaran
                    </span>
                    <h1 class="mt-3 text-3xl font-black tracking-tight sm:text-4xl">
                        Kalender Pendidikan Nasional &amp; Sekolah
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-blue-100 sm:text-base">
                        Pedoman jadwal kegiatan belajar mengajar PAUD Haqqul Yaqin Tahun Ajaran 2025/2026. Merujuk pada Kalender Pendidikan Nasional Kemendikdasmen dan agenda kegiatan keagamaan yayasan.
                    </p>
                </div>

                <div class="no-print flex shrink-0 items-center gap-3">
                    <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-blue-950 shadow-md transition hover:bg-blue-50">
                        <svg class="h-4 w-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Kalender
                    </button>
                    <a href="{{ route('akademik.kurikulum') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-white/20">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= LEGENDA KETERANGAN WARNA ================= -->
    <section class="mx-auto -mt-6 max-w-7xl px-6 lg:px-8">
        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-lg shadow-blue-950/5">
            <h3 class="text-xs font-black uppercase tracking-wider text-slate-500">Keterangan Warna Kalender:</h3>
            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-red-500 text-xs font-black text-white shadow-sm">■</span>
                    <div>
                        <span class="block text-xs font-black text-red-900">WARNA MERAH</span>
                        <span class="text-xs text-red-700">Libur Nasional &amp; Libur Semester</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-orange-200 bg-orange-50 p-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-orange-500 text-xs font-black text-white shadow-sm">■</span>
                    <div>
                        <span class="block text-xs font-black text-orange-950">WARNA ORANGE</span>
                        <span class="text-xs text-orange-800">Hari Besar Nasional, Keagamaan &amp; Perayaan</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-blue-200 bg-blue-50 p-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white shadow-sm">■</span>
                    <div>
                        <span class="block text-xs font-black text-blue-950">WARNA BIRU</span>
                        <span class="text-xs text-blue-700">Awal Semester / MPLS / Pembagian Rapor</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TAB SEMESTER ================= -->
    <section class="print-container mx-auto mt-8 max-w-7xl px-6 lg:px-8">
        <div class="no-print mb-6 flex justify-center">
            <div class="inline-flex rounded-2xl bg-white p-1.5 shadow-md shadow-blue-950/5">
                <button id="btn-sem-1" onclick="switchSemester(1)" class="rounded-xl bg-blue-950 px-6 py-2.5 text-xs font-extrabold text-white transition">
                    Semester Gasal (Juli - Desember 2025)
                </button>
                <button id="btn-sem-2" onclick="switchSemester(2)" class="rounded-xl px-6 py-2.5 text-xs font-extrabold text-slate-600 transition hover:text-blue-950">
                    Semester Genap (Januari - Juni 2026)
                </button>
            </div>
        </div>

        <!-- ================= KONTEN SEMESTER 1 (GASAL) ================= -->
        <div id="semester-1" class="space-y-8">
            <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-md sm:p-8">
                <div class="flex flex-col justify-between border-b border-slate-100 pb-4 sm:flex-row sm:items-center">
                    <div>
                        <span class="rounded-md bg-blue-100 px-2.5 py-1 text-[11px] font-black uppercase text-blue-800">Tahun Ajaran 2025/2026</span>
                        <h2 class="mt-2 text-xl font-black text-blue-950 sm:text-2xl">Semester 1 (Gasal) • Juli s.d. Desember 2025</h2>
                    </div>
                    <span class="mt-2 text-xs font-medium text-slate-500 sm:mt-0">Fokus: Adaptasi Anak (MPLS), Pembiasaan Adab &amp; P5</span>
                </div>

                <!-- GRID 6 BULAN (JULI - DES) -->
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                    <!-- JULI 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Juli 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Semester Baru</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Awal tahun ajaran baru, Masa Pengenalan Lingkungan Sekolah (MPLS).</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>1 - 12 Juli: Libur Akhir Semester Tahun Lalu (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-blue-50 p-2 font-semibold text-blue-800">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                <span>14 Juli: Hari Pertama Masuk Sekolah &amp; MPLS</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>23 Juli: Peringatan Hari Anak Nasional (Orange)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- AGUSTUS 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Agustus 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Kemerdekaan RI</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Pawai semarak kemerdekaan dan lomba ketangkasan cilik.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>15 Agustus: Semarak Lomba Cilik Kemerdekaan (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>17 Agustus: HUT Kemerdekaan RI Ke-80 (Merah)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- SEPTEMBER 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">September 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Maulid Nabi</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Peringatan hari besar Islam dan evaluasi tengah semester.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>5 September: Libur Nasional Maulid Nabi SAW (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>8 September: Pentas Kisah Tauladan Rasulullah (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-blue-50 p-2 font-semibold text-blue-800">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                <span>22 - 26 September: Penilaian Tengah Semester (PTS Gasal)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- OKTOBER 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Oktober 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Hari Santri &amp; Sumpah Pemuda</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Kegiatan manasik haji cilik dan pentas busana muslim.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>22 Oktober: Peringatan Hari Santri Nasional (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>25 Oktober: Peragaan Manasik Haji Cilik PAUD (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>28 Oktober: Hari Sumpah Pemuda (Orange)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- NOVEMBER 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">November 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Hari Pahlawan &amp; Guru</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Eksplorasi tema profesi dan unjuk rasa syukur bersama orang tua.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>10 November: Hari Pahlawan - Karnaval Profesi (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>25 November: Hari Guru Nasional &amp; Apresiasi Pendidik (Orange)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- DESEMBER 2025 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Desember 2025</h4>
                            <span class="text-[10px] font-bold text-slate-400">Rapor &amp; Libur Semester</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Penyerahan buku rapor semester 1 dan libur semester gasal.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-blue-50 p-2 font-semibold text-blue-800">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                <span>19 Desember: Pembagian Rapor Semester 1</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>22 - 31 Des: Libur Semester Gasal (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>25 Desember: Libur Nasional Hari Raya Natal (Merah)</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <!-- ================= KONTEN SEMESTER 2 (GENAP) ================= -->
        <div id="semester-2" class="hidden space-y-8">
            <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-md sm:p-8">
                <div class="flex flex-col justify-between border-b border-slate-100 pb-4 sm:flex-row sm:items-center">
                    <div>
                        <span class="rounded-md bg-orange-100 px-2.5 py-1 text-[11px] font-black uppercase text-orange-800">Tahun Ajaran 2025/2026</span>
                        <h2 class="mt-2 text-xl font-black text-blue-950 sm:text-2xl">Semester 2 (Genap) • Januari s.d. Juni 2026</h2>
                    </div>
                    <span class="mt-2 text-xs font-medium text-slate-500 sm:mt-0">Fokus: Ramadhan Ceria, Tahfidz &amp; Pelepasan Siswa</span>
                </div>

                <!-- GRID 6 BULAN (JAN - JUNI) -->
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                    <!-- JANUARI 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Januari 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Awal Masuk Genap</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Awal masuk semester genap dan peringatan Isra Mi'raj.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>1 Januari: Libur Nasional Tahun Baru Masehi (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-blue-50 p-2 font-semibold text-blue-800">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                <span>5 Januari: Hari Pertama Masuk Semester Genap</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>16 Januari: Libur Nasional Isra Mi'raj Nabi SAW (Merah)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- FEBRUARI 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Februari 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Tahun Baru Imlek &amp; Tarhib</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Kegiatan tarhib menyambut bulan suci Ramadhan 1447 H.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>17 Februari: Libur Nasional Tahun Baru Imlek 2577 (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>18 Februari: Pawai Tarhib Ramadhan Cilik (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>19 - 21 Feb: Libur Awal Puasa Ramadhan (Merah)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- MARET 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Maret 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Idul Fitri 1447 H</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Pesantren kilat PAUD, zakat fitrah, dan libur Idul Fitri.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>9 - 13 Maret: Pesantren Kilat Ramadhan PAUD (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>19 - 20 Maret: Libur Nasional Hari Raya Idul Fitri (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>21 - 28 Maret: Cuti Bersama Libur Idul Fitri (Merah)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- APRIL 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">April 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Halal Bihalal &amp; Kartini</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Silaturahmi keluarga besar PAUD dan peringatan Hari Kartini.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>6 April: Halal Bihalal &amp; Masuk Sekolah Pasca Idul Fitri (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>21 April: Peringatan Hari Kartini - Pakaian Adat (Orange)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- MEI 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Mei 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Hardiknas &amp; Idul Adha</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Pentas karya anak, Hari Pendidikan Nasional, dan Idul Adha.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>1 Mei: Libur Nasional Hari Buruh Internasional (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>2 Mei: Hari Pendidikan Nasional (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>27 Mei: Libur Nasional Hari Raya Idul Adha 1447 H (Merah)</span>
                            </li>
                        </ul>
                    </div>

                    <!-- JUNI 2026 -->
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                            <h4 class="font-black text-blue-950">Juni 2026</h4>
                            <span class="text-[10px] font-bold text-slate-400">Pentas Akhir &amp; Libur Semester</span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-600">Haflah akhirussanah, pembagian buku rapor genap, dan libur kenaikan kelas.</p>
                        <ul class="mt-3 space-y-2 text-xs">
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>1 Juni: Libur Nasional Hari Lahir Pancasila (Merah)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-orange-50 p-2 font-semibold text-orange-800">
                                <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                                <span>13 Juni: Haflah Akhirussanah &amp; Wisuda Kelulusan TK (Orange)</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-blue-50 p-2 font-semibold text-blue-800">
                                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                                <span>19 Juni: Pembagian Rapor Semester Genap</span>
                            </li>
                            <li class="flex items-center gap-2 rounded-lg bg-red-50 p-2 font-semibold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                <span>22 Juni - 11 Juli: Libur Akhir Semester Genap / Kenaikan Kelas (Merah)</span>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>

        <!-- ================= TABEL DETAIL AGENDA ================= -->
        <div class="mt-10 rounded-3xl border border-blue-100 bg-white p-6 shadow-md sm:p-8">
            <h3 class="text-lg font-black text-blue-950 sm:text-xl">Ringkasan Ketentuan Libur &amp; Perayaan</h3>
            <p class="mt-1 text-xs text-slate-500">Rincian kategori hari penting sesuai petunjuk kalender pendidikan resmi.</p>

            <div class="mt-6 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b-2 border-slate-200 text-slate-600">
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Warna Tanda</th>
                            <th class="py-3 px-3">Kegiatan Terkait</th>
                            <th class="py-3 px-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        <tr>
                            <td class="py-3.5 px-3 font-bold text-red-700">Libur Nasional</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-black text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span> Merah
                                </span>
                            </td>
                            <td class="py-3.5 px-3">HUT RI, Maulid Nabi, Natal, Tahun Baru, Idul Fitri, Idul Adha, Hari Buruh, Hari Lahir Pancasila.</td>
                            <td class="py-3.5 px-3 text-slate-500">Kegiatan belajar di PAUD diliburkan penuh.</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-3 font-bold text-red-700">Libur Semester</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-black text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span> Merah
                                </span>
                            </td>
                            <td class="py-3.5 px-3">Libur Semester Gasal (Desember) dan Libur Akhir Semester Genap (Juni - Juli).</td>
                            <td class="py-3.5 px-3 text-slate-500">Masa istirahat siswa dan persiapan pembelajaran semester baru oleh dewan guru.</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-3 font-bold text-orange-700">Hari Besar &amp; Perayaan</td>
                            <td class="py-3.5 px-3">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-100 px-2.5 py-1 text-[11px] font-black text-orange-700">
                                    <span class="h-2 w-2 rounded-full bg-orange-500"></span> Orange
                                </span>
                            </td>
                            <td class="py-3.5 px-3">Hari Anak Nasional, Hari Santri, Peragaan Manasik Cilik, Sumpah Pemuda, Hari Guru, Pawai Tarhib Ramadhan, Pesantren Kilat Cilik, Hari Kartini, Hardiknas, Haflah Wisuda.</td>
                            <td class="py-3.5 px-3 text-slate-500">Kegiatan tematik seru, edukatif, dan sarat nilai ibadah serta nasionalisme di sekolah.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="relative overflow-hidden bg-blue-950 px-6 pb-6 pt-16 text-white sm:pt-20">
    <div class="mx-auto max-w-7xl">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-[92px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-white px-2 py-1.5 shadow-md">
                        <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan" class="h-9 w-9 object-contain">
                        <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD" class="h-9 w-9 object-contain">
                    </span>
                    <div>
                        <h4 class="text-sm font-black text-white">PAUD HAQQUL YAQIN</h4>
                        <p class="text-[9px] font-bold text-orange-400">BELAJAR • BERMAIN • BERTUMBUH</p>
                    </div>
                </div>
                <p class="mt-4 text-xs leading-relaxed text-blue-200">
                    Lembaga Pendidikan Anak Usia Dini yang berfokus membentuk karakter berakhlak mulia, cerdas, kreatif, dan mandiri.
                </p>
            </div>

            <div>
                <h4 class="text-base font-extrabold text-white">Menu Akademik</h4>
                <ul class="mt-4 space-y-2 text-xs text-blue-200">
                    <li><a href="{{ route('akademik.kurikulum') }}" class="hover:text-orange-300">Kurikulum Nasional &amp; Agama</a></li>
                    <li><a href="{{ route('akademik.kalender') }}" class="hover:text-orange-300">Kalender Pendidikan</a></li>
                    <li><a href="{{ route('landing') }}#program" class="hover:text-orange-300">Program Kelompok Bermain (KB)</a></li>
                    <li><a href="{{ route('landing') }}#program" class="hover:text-orange-300">Program Taman Kanak-Kanak (TK)</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-base font-extrabold text-white">Kontak Kami</h4>
                <ul class="mt-4 space-y-2 text-xs text-blue-200">
                    <li>WhatsApp: +62 821-3444-2451</li>
                    <li>Email: humas@haqqulyaqin.or.id</li>
                    <li>Telepon: (0293) 321654</li>
                </ul>
            </div>

            <div>
                <h4 class="text-base font-extrabold text-white">Lokasi Sekolah</h4>
                <p class="mt-4 text-xs leading-relaxed text-blue-200">
                    Jln. Cempaka RT. 01 RW. 01, Mertoyudan, Kecamatan Mertoyudan, Kabupaten Magelang, Jawa Tengah.
                </p>
            </div>
        </div>

        <div class="mt-12 border-t border-white/15 pt-6 text-center text-xs text-blue-300 sm:flex sm:justify-between">
            <p>&copy; {{ date('Y') }} PAUD Haqqul Yaqin. All rights reserved.</p>
            <p class="mt-2 font-medium sm:mt-0">Belajar • Bermain • Bertumbuh</p>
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
            b1.className = 'rounded-xl bg-blue-950 px-6 py-2.5 text-xs font-extrabold text-white transition';
            b2.className = 'rounded-xl px-6 py-2.5 text-xs font-extrabold text-slate-600 transition hover:text-blue-950';
        } else {
            s1.classList.add('hidden');
            s2.classList.remove('hidden');
            b2.className = 'rounded-xl bg-blue-950 px-6 py-2.5 text-xs font-extrabold text-white transition';
            b1.className = 'rounded-xl px-6 py-2.5 text-xs font-extrabold text-slate-600 transition hover:text-blue-950';
        }
    }
</script>

@endsection
