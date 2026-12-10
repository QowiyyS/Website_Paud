@extends('layouts.app')

@section('title', 'Kurikulum | PAUD Haqqul Yaqin')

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

    .curriculum-card {
        transition: transform 400ms cubic-bezier(.22, 1, .36, 1), box-shadow 400ms ease;
    }

    .curriculum-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, .08);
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
                <a href="{{ route('akademik.kurikulum') }}" class="nav-menu-link flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 transition hover:bg-blue-100">Akademik</a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('landing') }}#program" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="block rounded-xl bg-orange-50 px-3 py-3 text-sm font-bold text-orange-600">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="block rounded-xl px-3 py-3 text-sm font-bold text-blue-950 hover:bg-blue-50">Kalender Pendidikan</a>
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

<main>
    <!-- ================= HERO KURIKULUM (FOTO SAMA DENGAN DASHBOARD DEPAN) ================= -->
    <section class="relative isolate min-h-[460px] w-full overflow-hidden bg-blue-900 sm:min-h-[500px]">
        <!-- FOTO HERO DASHBOARD DEPAN -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img
                src="{{ asset('images/paud-haqqul-yaqin.jpg') }}"
                alt="Gedung PAUD Haqqul Yaqin"
                class="absolute inset-0 h-full w-full object-cover object-center"
                style="object-position: center 35%;">
        </div>

        <!-- OVERLAY BIRU SEPERTI HERO DASHBOARD -->
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-blue-950/95 via-blue-900/80 to-blue-900/45"></div>
        <div class="absolute inset-x-0 bottom-0 z-10 h-24 bg-gradient-to-t from-[#FFF8ED] via-[#FFF8ED]/35 to-transparent"></div>

        <!-- DEKORASI ORNAMEN -->
        <div class="pointer-events-none absolute -right-20 -top-24 z-0 h-72 w-72 rounded-full border-[35px] border-orange-400/25"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-20 z-0 h-64 w-64 rounded-full bg-orange-400/20"></div>

        <div class="relative z-10 mx-auto flex min-h-[460px] max-w-7xl items-center px-6 py-16 sm:min-h-[500px] lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-orange-300 backdrop-blur-md">
                    <span>★</span> Kurikulum Pembelajaran Terpadu
                </div>

                <h1 class="mt-5 text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Kurikulum PAUD <br>
                    <span class="text-orange-400">Haqqul Yaqin</span>
                </h1>

                <p class="mt-5 text-base leading-relaxed text-blue-100 sm:text-lg">
                    PAUD Haqqul Yaqin mengintegrasikan <strong>2 Kurikulum Utama</strong>: Kurikulum Nasional dan Kurikulum Agama Islam. Perpaduan ini membina kecerdasan kognitif, motorik, sosial-emosional, sekaligus menegakkan fondasi aqidah, akhlak mulia, dan kecintaan pada Al-Qur'an sejak usia dini.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4 text-xs font-semibold text-white/90">
                    <span class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Kurikulum Nasional
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span> Kurikulum Agama Islam
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-blue-300"></span> Pendekatan Bermain Bermakna
                    </span>
                </div>
            </div>
        </div>

        <!-- GELOMBANG PEMISAH HERO DAN KONTEN -->
        <div class="pointer-events-none absolute bottom-0 left-0 z-20 w-full overflow-hidden leading-none">
            <svg class="block h-16 w-full" viewBox="0 0 1440 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,55 C180,100 330,15 520,52 C730,95 850,18 1060,52 C1230,82 1340,25 1440,52 L1440,100 L0,100 Z" fill="#FFF8ED" />
            </svg>
        </div>
    </section>

    <!-- ================= PENGANTAR INTEGRASI 2 KURIKULUM ================= -->
    <section class="relative overflow-hidden bg-[#FFF8ED] px-6 py-16 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-block rounded-full bg-orange-100 px-4 py-1.5 text-xs font-black uppercase tracking-wider text-orange-700">
                    Dua Kurikulum Terpadu
                </span>
                <h2 class="mt-4 text-2xl font-black text-blue-950 sm:text-4xl">
                    Membina Generasi yang Cerdas, Terampil, dan Berkarakter Qur'ani
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Di PAUD Haqqul Yaqin, anak tidak sekadar belajar membaca atau berhitung, melainkan tumbuh secara utuh melalui perpaduan standar pendidikan anak usia dini nasional dengan nilai-nilai agama Islam yang diterapkan secara hangat, menyenangkan, dan aplikatif.
                </p>
            </div>

            <!-- DUA CARD KURIKULUM UTAMA -->
            <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-2">

                <!-- 1. KURIKULUM NASIONAL -->
                <div class="curriculum-card relative flex flex-col justify-between rounded-3xl border border-blue-100 bg-white p-7 shadow-lg shadow-blue-950/5 sm:p-9">
                    <div>
                        <h3 class="text-2xl font-black text-blue-950">Kurikulum Nasional</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Mengikuti standar kurikulum anak usia dini resmi Kemendikdasmen (Kurikulum Merdeka PAUD) yang berfokus pada tahapan perkembangan anak usia 2-6 tahun melalui pembelajaran berbasis aktivitas, eksplorasi, dan bermain aktif.
                        </p>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Capaian &amp; Fokus Pembelajaran:</h4>
                            <ul class="mt-3 space-y-3 text-sm text-slate-700">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Nilai Agama &amp; Budi Pekerti:</strong> Mengenal ciptaan Tuhan, menghormati sesama, dan menjaga lingkungan sekitar.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Jati Diri &amp; Kemandirian:</strong> Pengenalan emosi, disiplin diri, motorik kasar/halus, dan interaksi sosial positif.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Dasar Literasi &amp; STEAM:</strong> Keterampilan berbahasa, numerasi dasar, sains sederhana, seni, dan kreativitas bereksplorasi.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">✓</span>
                                    <span><strong>Projek Penguatan Karakter:</strong> Belajar kolaboratif yang kontekstual dengan kehidupan sehari-hari anak.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl bg-blue-50/70 p-4 text-xs font-medium text-blue-900">
                        Dipantau dan dievaluasi berkala melalui laporan perkembangan anak (rapor semester) sesuai ketentuan dinas pendidikan.
                    </div>
                </div>

                <!-- 2. KURIKULUM AGAMA -->
                <div class="curriculum-card relative flex flex-col justify-between rounded-3xl border border-orange-200 bg-white p-7 shadow-lg shadow-orange-950/5 sm:p-9">
                    <div>
                        <h3 class="text-2xl font-black text-blue-950">Kurikulum Agama Islam</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Kurikulum kekhasan Yayasan Hidayatullah Haqqul Yaqin yang menanamkan akidah salimah, pembiasaan ibadah praktis, adab islami, serta hafalan surat-surat pendek sejak usia dini dengan metode kasih sayang.
                        </p>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Materi &amp; Pembiasaan Islami:</h4>
                            <ul class="mt-3 space-y-3 text-sm text-slate-700">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Tahfidz &amp; Tahsin Cilik:</strong> Bimbingan membaca Hijaiyah (metode ramah anak) dan hafalan surat-surat pendek Juz 30.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Doa Harian &amp; Hadits Pilihan:</strong> Doa sebelum dan sesudah beraktivitas, doa kedua orang tua, serta hadits adab &amp; kasih sayang.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Praktik Ibadah Terbimbing:</strong> Wudhu sederhana, sholat dhuha bersama secara bertahap, dan infaq Jumat berkah.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-bold text-orange-600">✓</span>
                                    <span><strong>Kisah Para Nabi &amp; Adab:</strong> Meneladani akhlak Rasulullah SAW, rasa hormat kepada orang tua, serta saling menyayangi kawan.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-8 rounded-2xl bg-orange-50/70 p-4 text-xs font-medium text-orange-950">
                        Disajikan lewat lagu islami, bercerita interaktif, dan praktik langsung yang menyenangkan tanpa paksaan.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= IMPLEMENTASI DALAM KELAS ================= -->
    <section class="relative overflow-hidden bg-white px-6 py-16 sm:py-20 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-[minmax(0,.78fr)_minmax(0,1.22fr)] lg:gap-16">
                <!-- GAMBAR DARI DASHBOARD DEPAN KEDUA -->
                <div class="relative mx-auto w-full max-w-md overflow-hidden rounded-3xl shadow-2xl ring-1 ring-blue-100 lg:mx-0 lg:mt-8">
                    <img
                        src="{{ asset('images/famget.jpg') }}"
                        alt="Kegiatan Belajar dan Kebersamaan Siswa PAUD"
                        class="h-[300px] w-full object-cover object-center transition duration-500 hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-white">
                        <span class="rounded-lg bg-orange-500 px-3 py-1 text-xs font-bold uppercase tracking-wider">Suasana Belajar</span>
                        <h4 class="mt-2 text-lg font-bold">Belajar Melalui Bermain (Play-Based Learning)</h4>
                        <p class="mt-1 text-xs text-blue-100">Kombinasi eksplorasi dunia nyata dan bimbingan nilai Islami yang hangat setiap hari.</p>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-orange-600">Penerapan Sehari-Hari</span>
                    <h2 class="mt-2 text-2xl font-black text-blue-950 sm:text-3xl">Bagaimana Kedua Kurikulum Diterapkan?</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Kedua kurikulum tidak diajarkan secara terpisah atau memberatkan anak, melainkan dirajut dalam rutinitas harian yang mengalir alami:
                    </p>

                    <div class="mt-6 space-y-4">
                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-orange-500 font-black text-white">
                                1
                            </span>
                            <div>
                                <h4 class="font-bold text-blue-950">Penyambutan &amp; Pembiasaan Pagi (Islamic Morning Circle)</h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Salam, senyum, sapa, hafalan doa pendek, muroja'ah surat juz 30, dan sholat dhuha ringan.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 font-black text-white">
                                2
                            </span>
                            <div>
                                <h4 class="font-bold text-blue-950">Sentra Eksplorasi Kurikulum Nasional</h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Kegiatan motorik, pengenalan bentuk, angka, sains sederhana, gerak &amp; lagu, serta melukis atau menyusun balok.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 rounded-2xl border border-slate-100 bg-[#FFF8ED] p-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 font-black text-white">
                                3
                            </span>
                            <div>
                                <h4 class="font-bold text-blue-950">Makan Bersama Beradab &amp; Refleksi Cerita</h4>
                                <p class="mt-1 text-xs leading-relaxed text-slate-600">Mencuci tangan tertib, berdoa makan, adab tangan kanan, berbagi dengan teman, dan penutupan dengan kisah teladan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('akademik.kalender') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-950 px-5 py-3 text-xs font-bold text-white shadow-md transition hover:bg-blue-900">
                            Lihat Kalender Pendidikan →
                        </a>
                        <a href="{{ route('pendaftaran.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-5 py-3 text-xs font-bold text-white shadow-md transition hover:bg-orange-600">
                            Daftar Siswa Baru
                        </a>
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
        <div class="flex flex-col justify-between gap-8 md:flex-row md:items-center">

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

                <a href="{{ route('landing') }}#beranda" class="transition hover:text-orange-400">
                    Beranda
                </a>

                <a href="{{ route('landing') }}#tentang" class="transition hover:text-orange-400">
                    Tentang Kami
                </a>

                <a href="{{ route('landing') }}#program" class="transition hover:text-orange-400">
                    Program
                </a>

                <a href="{{ route('landing') }}#pendaftaran" class="transition hover:text-orange-400">
                    Pendaftaran
                </a>

            </nav>

        </div>


        <!-- GARIS PEMISAH -->
        <div class="my-9 border-t border-white/25"></div>


        <!-- INFORMASI KONTAK DAN ALAMAT -->
        <div class="grid gap-10 md:grid-cols-2 lg:gap-20">


            <!-- KONTAK -->
            <div>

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
                            ?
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
                            ?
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
                            ?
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
                            ?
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
            <div>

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
                Belajar � Bermain � Bertumbuh
            </p>

        </div>

    </div>

</footer>

@endsection
