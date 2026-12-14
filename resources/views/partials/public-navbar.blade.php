@php
    $isLanding = $isLanding ?? false;
    $active = $active ?? null;
    $prefix = $isLanding ? '' : route('landing');

    $isProfilActive = in_array($active, ['profil.sekolah', 'profil.visi-misi', 'profil.gtk'], true);
    $isAkademikActive = in_array($active, ['akademik.kurikulum', 'akademik.kalender', 'akademik.jadwal'], true);
    $isKontakActive = $active === 'kontak';
    $isBerandaActive = $active === 'beranda';
@endphp

<header class="sticky top-0 z-50 border-t-2 border-blue-950/90 border-b border-blue-100 bg-[#FFFDFC]/95 shadow-sm backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-2 overflow-visible px-3.5 py-2.5 sm:px-6 sm:py-3 lg:gap-3 lg:px-6 xl:gap-6 xl:px-8" aria-label="Navigasi Utama">

        <!-- IDENTITAS SEKOLAH -->
        <a href="{{ $prefix }}#beranda" class="group flex min-w-0 shrink-0 items-center gap-2.5 sm:gap-3">
            <span class="flex h-10 w-[80px] shrink-0 items-center justify-center gap-1 rounded-xl bg-white px-1.5 py-1 shadow-md ring-1 ring-blue-100 transition group-hover:rotate-1 sm:h-11 sm:w-[92px] sm:gap-1.5 sm:px-2 sm:py-1.5">
                <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan Hidayatullah Haqqul Yaqin" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
                <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="h-8 w-8 object-contain sm:h-9 sm:w-9">
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-black tracking-wide text-blue-950 sm:text-sm xl:text-base">PAUD HAQQUL YAQIN</span>
                <p class="mt-0.5 truncate text-[8px] font-bold tracking-wider text-orange-500 sm:text-[9px] xl:text-[10px]">BELAJAR • BERMAIN • BERTUMBUH</p>
            </div>
        </a>

        <!-- MENU NAVIGASI DESKTOP (>= 1024px) -->
        <div class="hidden min-w-0 flex-1 items-center justify-center gap-0.5 overflow-visible lg:flex xl:gap-1" id="nav-container">
            <a href="{{ $prefix }}#beranda"
               class="nav-menu-link whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] transition xl:px-3 xl:text-sm {{ $isBerandaActive ? 'bg-blue-50 font-bold text-blue-700 hover:bg-blue-100' : 'font-semibold text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">
                Beranda
            </a>

            <div class="group relative">
                <a href="{{ $prefix }}#tentang"
                   class="nav-menu-link flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] transition xl:px-3 xl:text-sm {{ $isProfilActive ? 'bg-blue-50 font-bold text-blue-700 hover:bg-blue-100' : 'font-semibold text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">
                    <span>Profil</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('profil.sekolah') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'profil.sekolah' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">Profil Sekolah</a>
                    <a href="{{ $prefix }}#tentang" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'profil.visi-misi' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'profil.gtk' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">GTK</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ $prefix }}#program"
                   class="nav-menu-link flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] transition xl:px-3 xl:text-sm {{ $isAkademikActive ? 'bg-blue-50 font-bold text-blue-700 hover:bg-blue-100' : 'font-semibold text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">
                    <span>Akademik</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ $prefix }}#program" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'akademik.kurikulum' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'akademik.kalender' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold {{ $active === 'akademik.jadwal' ? 'bg-orange-50 text-orange-600' : 'text-blue-950 hover:bg-blue-50' }}">Jadwal Pelajaran</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ $prefix }}#kegiatan"
                   class="nav-menu-link flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700 xl:px-3 xl:text-sm">
                    <span>Kegiatan</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </a>
                <div class="nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ $prefix }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Program Sekolah</a>
                    <a href="{{ $prefix }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="{{ $prefix }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="{{ $prefix }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Pengumuman</a>
                    <a href="{{ $prefix }}#kegiatan" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold text-blue-950 hover:bg-blue-50">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="{{ $prefix }}#berita" class="nav-menu-link whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-semibold text-blue-950 transition hover:bg-orange-50 hover:text-orange-700 xl:px-3 xl:text-sm">Berita</a>
            <a href="{{ route('kontak') }}" class="nav-menu-link whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] transition xl:px-3 xl:text-sm {{ $isKontakActive ? 'bg-blue-50 font-bold text-blue-700 hover:bg-blue-100' : 'font-semibold text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">Kontak</a>
        </div>

        <!-- AKSI PENDAFTARAN DAN LOGIN DESKTOP (>= 1024px) -->
        <div class="hidden shrink-0 items-center gap-2 lg:flex">
            @auth
                <a href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : (auth()->user()->peran === 'guru' ? route('guru.dashboard') : route('wali.dashboard')) }}"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-4 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 xl:px-5 xl:py-2.5 xl:text-sm"
                    style="background: linear-gradient(135deg, #245477, #1d4ed8); box-shadow: 0 8px 18px rgba(36, 84, 119, .25);">
                    <span class="text-base">↪</span> Dashboard
                </a>
            @else
                <a href="{{ route('pendaftaran.create') }}"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3.5 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 xl:px-5 xl:py-2.5 xl:text-sm"
                    style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 8px 18px rgba(234, 88, 12, .25);">
                    <span aria-hidden="true" style="position: relative; display: inline-flex; width: 15px; height: 15px; flex: 0 0 15px; align-items: center; justify-content: center; border-radius: 9999px; background: rgba(110, 231, 183, .28);">
                        <span style="position: absolute; width: 15px; height: 15px; border-radius: 9999px; background: rgba(110, 231, 183, .45); animation: status-pulse 1.4s ease-in-out infinite;"></span>
                        <span style="position: relative; width: 10px; height: 10px; border-radius: 9999px; background: #6ee7b7; box-shadow: 0 0 8px rgba(110, 231, 183, .95);"></span>
                    </span>
                    Daftar SPMB
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3.5 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 xl:px-5 xl:py-2.5 xl:text-sm"
                    style="background: linear-gradient(135deg, #245477, #12304a); box-shadow: 0 8px 18px rgba(18, 48, 74, .25);">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="display: block; width: 16px; height: 16px; flex: 0 0 16px;">
                        <path d="M14 5h3.5A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5H14" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" />
                        <path d="M4 12h10m0 0-3.5-3.5M14 12 10.5 15.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Masuk
                </a>
            @endauth
        </div>

        <!-- TOMBOL HAMBURGER MOBILE & TABLET (< 1024px) -->
        <button
            type="button"
            id="mobile-menu-toggle"
            aria-expanded="false"
            aria-controls="mobile-public-menu"
            aria-label="Buka menu navigasi"
            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-blue-100 bg-white text-blue-950 shadow-sm transition hover:bg-orange-50 hover:text-orange-600 lg:hidden">
            <svg id="mobile-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg id="mobile-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

    </nav>

    <!-- DRAWER MENU MOBILE & TABLET (< 1024px) -->
    <div id="mobile-public-menu" class="hidden max-h-[calc(100vh-4.25rem)] overflow-y-auto border-t border-blue-100 bg-[#FFFDFC] px-4 pb-5 pt-3 shadow-xl lg:hidden">
        <div class="mx-auto max-w-2xl space-y-1.5">
            <a href="{{ $prefix }}#beranda" data-mobile-link class="block rounded-xl px-3.5 py-2.5 text-sm font-bold {{ $isBerandaActive ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50' }}">
                Beranda
            </a>

            <!-- ACCORDION PROFIL -->
            <div class="rounded-xl border border-slate-100 bg-white/80">
                <button type="button" data-mobile-accordion class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold {{ $isProfilActive ? 'text-blue-700' : 'text-blue-950' }}" aria-expanded="{{ $isProfilActive ? 'true' : 'false' }}">
                    <span>Profil</span>
                    <svg class="h-4 w-4 shrink-0 transition-transform {{ $isProfilActive ? 'rotate-180' : '' }}" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </button>
                <div class="{{ $isProfilActive ? '' : 'hidden' }} space-y-1 border-t border-slate-100 px-2.5 py-2">
                    <a href="{{ route('profil.sekolah') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'profil.sekolah' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Profil Sekolah</a>
                    <a href="{{ $prefix }}#tentang" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'profil.visi-misi' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'profil.gtk' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">GTK</a>
                </div>
            </div>

            <!-- ACCORDION AKADEMIK -->
            <div class="rounded-xl border border-slate-100 bg-white/80">
                <button type="button" data-mobile-accordion class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold {{ $isAkademikActive ? 'text-blue-700' : 'text-blue-950' }}" aria-expanded="{{ $isAkademikActive ? 'true' : 'false' }}">
                    <span>Akademik</span>
                    <svg class="h-4 w-4 shrink-0 transition-transform {{ $isAkademikActive ? 'rotate-180' : '' }}" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </button>
                <div class="{{ $isAkademikActive ? '' : 'hidden' }} space-y-1 border-t border-slate-100 px-2.5 py-2">
                    <a href="{{ $prefix }}#program" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'akademik.kurikulum' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'akademik.kalender' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $active === 'akademik.jadwal' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Jadwal Pelajaran</a>
                </div>
            </div>

            <!-- ACCORDION KEGIATAN -->
            <div class="rounded-xl border border-slate-100 bg-white/80">
                <button type="button" data-mobile-accordion class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold text-blue-950" aria-expanded="false">
                    <span>Kegiatan</span>
                    <svg class="h-4 w-4 shrink-0 transition-transform" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                </button>
                <div class="hidden space-y-1 border-t border-slate-100 px-2.5 py-2">
                    <a href="{{ $prefix }}#kegiatan" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Program Sekolah</a>
                    <a href="{{ $prefix }}#kegiatan" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="{{ $prefix }}#kegiatan" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="{{ $prefix }}#kegiatan" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Pengumuman</a>
                    <a href="{{ $prefix }}#kegiatan" data-mobile-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="{{ $prefix }}#berita" data-mobile-link class="block rounded-xl px-3.5 py-2.5 text-sm font-bold text-blue-950 hover:bg-orange-50">
                Berita
            </a>
            <a href="{{ route('kontak') }}" data-mobile-link class="block rounded-xl px-3.5 py-2.5 text-sm font-bold {{ $isKontakActive ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50' }}">
                Kontak
            </a>

            <!-- AKSI CTA MOBILE -->
            <div class="mt-3 grid grid-cols-1 gap-2.5 border-t border-blue-100 pt-3.5 min-[420px]:grid-cols-2">
                @auth
                    <a href="{{ auth()->user()->peran === 'admin' ? route('admin.dashboard') : (auth()->user()->peran === 'guru' ? route('guru.dashboard') : route('wali.dashboard')) }}"
                       class="col-span-full inline-flex items-center justify-center gap-2 rounded-full px-5 py-3 text-xs font-black text-white shadow-md"
                       style="background: linear-gradient(135deg, #245477, #1d4ed8);">
                        <span>↪</span> Dashboard
                    </a>
                @else
                    <a href="{{ route('pendaftaran.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-full px-4 py-3 text-xs font-black text-white shadow-md"
                       style="background: linear-gradient(135deg, #f97316, #ea580c);">
                        <span aria-hidden="true" style="position: relative; display: inline-flex; width: 14px; height: 14px; flex: 0 0 14px; align-items: center; justify-content: center; border-radius: 9999px; background: rgba(110, 231, 183, .28);">
                            <span style="position: absolute; width: 14px; height: 14px; border-radius: 9999px; background: rgba(110, 231, 183, .45); animation: status-pulse 1.4s ease-in-out infinite;"></span>
                            <span style="position: relative; width: 9px; height: 9px; border-radius: 9999px; background: #6ee7b7;"></span>
                        </span>
                        Daftar SPMB
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-full px-4 py-3 text-xs font-black text-white shadow-md"
                       style="background: linear-gradient(135deg, #245477, #12304a);">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="display: block; width: 15px; height: 15px; flex: 0 0 15px;">
                            <path d="M14 5h3.5A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5H14" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" />
                            <path d="M4 12h10m0 0-3.5-3.5M14 12 10.5 15.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
