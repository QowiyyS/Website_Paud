@php
    $isLanding = $isLanding ?? false;
    $baseUrl = $isLanding ? '' : route('landing');
    $activeNav = $activeNav ?? '';
    $activeSub = $activeSub ?? '';

    $desktopItemBase = 'nav-menu-link whitespace-nowrap rounded-lg px-2 py-2 text-[13px] xl:px-3 xl:text-sm transition';
    $desktopActive = 'bg-blue-50 font-bold text-blue-700 hover:bg-blue-100';
    $desktopInactive = 'font-semibold text-blue-950 hover:bg-orange-50 hover:text-orange-700';

    $subActive = 'bg-orange-50 text-orange-600';
    $subInactive = 'text-blue-950 hover:bg-blue-50';
@endphp

<style>
    .public-nav-dropdown {
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
        transform: translateY(6px);
        transition: opacity 180ms ease, transform 180ms ease, visibility 180ms ease;
    }

    #nav-container .group:not(.dropdown-closed):hover > .public-nav-dropdown,
    #nav-container .group:not(.dropdown-closed):focus-within > .public-nav-dropdown {
        visibility: visible;
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
    }

    .public-nav-dropdown > a {
        white-space: nowrap;
        transition: transform 180ms ease, background-color 180ms ease, color 180ms ease;
    }

    .public-nav-dropdown > a:hover {
        transform: translateX(4px);
    }

    @keyframes public-status-pulse {
        0%, 100% { transform: scale(.7); opacity: .3; }
        50% { transform: scale(1.65); opacity: .95; }
    }
</style>

<!-- ================= NAVBAR PUBLIK RESPONSIF ================= -->
<header id="public-navbar-header" class="sticky top-0 z-50 border-t-2 border-blue-950/90 border-b border-blue-100 bg-[#FFFDFC]/95 shadow-sm backdrop-blur-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-2 overflow-visible px-3 py-2.5 sm:gap-3 sm:px-6 sm:py-3 lg:gap-3 xl:gap-6 lg:px-6 xl:px-8">

        <!-- IDENTITAS SEKOLAH -->
        <a href="{{ $baseUrl }}#beranda" class="group flex min-w-0 shrink-0 items-center gap-2 sm:gap-2.5 xl:gap-3">
            <span class="flex h-10 w-[74px] shrink-0 items-center justify-center gap-1 rounded-xl bg-white px-1.5 py-1 shadow-md ring-1 ring-blue-100 transition group-hover:rotate-1 sm:h-11 sm:w-[82px] xl:w-[92px] sm:gap-1.5 sm:px-2">
                <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan Hidayatullah Haqqul Yaqin" class="h-7 w-7 object-contain sm:h-8 sm:w-8 xl:h-9 xl:w-9">
                <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="h-7 w-7 object-contain sm:h-8 sm:w-8 xl:h-9 xl:w-9">
            </span>
            <div class="min-w-0">
                <span class="block truncate text-xs font-black tracking-wide text-blue-950 sm:text-sm xl:text-base">PAUD HAQQUL YAQIN</span>
                <span class="mt-0.5 block truncate text-[8px] font-bold tracking-wider text-orange-500 sm:text-[9px] xl:text-[10px]">BELAJAR • BERMAIN • BERTUMBUH</span>
            </div>
        </a>

        <!-- MENU NAVIGASI DESKTOP (LG KE ATAS) -->
        <div class="hidden min-w-0 flex-1 items-center justify-center gap-0.5 overflow-visible lg:flex xl:gap-1" id="nav-container">
            <a href="{{ $baseUrl }}#beranda"
               class="{{ $desktopItemBase }} {{ $activeNav === 'beranda' ? $desktopActive : $desktopInactive }}">
                Beranda
            </a>

            <div class="group relative">
                <a href="{{ $baseUrl }}#tentang"
                   class="{{ $desktopItemBase }} flex items-center gap-1 {{ $activeNav === 'profil' ? $desktopActive : $desktopInactive }}">
                    <span>Profil</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
                <div class="public-nav-dropdown absolute left-0 top-full z-50 mt-0 w-60 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ route('profil.sekolah') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'profil.sekolah' ? $subActive : $subInactive }}">Profil Sekolah</a>
                    <a href="{{ $baseUrl }}#tentang" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'profil.visi-misi' ? $subActive : $subInactive }}">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'profil.gtk' ? $subActive : $subInactive }}">GTK</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ $baseUrl }}#program"
                   class="{{ $desktopItemBase }} flex items-center gap-1 {{ $activeNav === 'akademik' ? $desktopActive : $desktopInactive }}">
                    <span>Akademik</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
                <div class="public-nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ $baseUrl }}#program" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'akademik.kurikulum' ? $subActive : $subInactive }}">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'akademik.kalender' ? $subActive : $subInactive }}">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $activeSub === 'akademik.jadwal' ? $subActive : $subInactive }}">Jadwal Pelajaran</a>
                </div>
            </div>

            <div class="group relative">
                <a href="{{ $baseUrl }}#kegiatan"
                   class="{{ $desktopItemBase }} flex items-center gap-1 {{ $activeNav === 'kegiatan' ? $desktopActive : $desktopInactive }}">
                    <span>Kegiatan</span>
                    <svg class="h-3.5 w-3.5 opacity-60 transition group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
                <div class="public-nav-dropdown absolute left-0 top-full z-50 mt-0 w-64 rounded-2xl border border-blue-100 bg-white p-2 shadow-xl shadow-blue-950/15">
                    <a href="{{ $baseUrl }}#kegiatan" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Program Sekolah</a>
                    <a href="{{ $baseUrl }}#kegiatan" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Ekstrakurikuler</a>
                    <a href="{{ $baseUrl }}#kegiatan" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Agenda Sekolah</a>
                    <a href="{{ $baseUrl }}#kegiatan" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Pengumuman</a>
                    <a href="{{ $baseUrl }}#kegiatan" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-bold {{ $subInactive }}">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="{{ $baseUrl }}#berita"
               class="{{ $desktopItemBase }} {{ $activeNav === 'berita' ? $desktopActive : $desktopInactive }}">
                Berita
            </a>
            <a href="{{ route('kontak') }}"
               class="{{ $desktopItemBase }} {{ $activeNav === 'kontak' ? $desktopActive : $desktopInactive }}">
                Kontak
            </a>
        </div>

        <!-- AKSI PENDAFTARAN, LOGIN / DASHBOARD & TOMBOL MENU MOBILE -->
        @php
            $dashboardUrl = auth()->check()
                ? (auth()->user()->isAdmin()
                    ? route('admin.dashboard')
                    : (auth()->user()->isGuru() ? route('guru.dashboard') : route('wali.dashboard')))
                : route('login');
        @endphp
        <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('pendaftaran.create') }}"
               class="hidden whitespace-nowrap items-center gap-2 rounded-full px-3.5 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:inline-flex xl:px-5 xl:py-2.5 xl:text-sm"
               style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 8px 18px rgba(234, 88, 12, .25);">
                <span aria-hidden="true" style="position: relative; display: inline-flex; width: 14px; height: 14px; flex: 0 0 14px; align-items: center; justify-content: center; border-radius: 9999px; background: rgba(110, 231, 183, .28);">
                    <span style="position: absolute; width: 14px; height: 14px; border-radius: 9999px; background: rgba(110, 231, 183, .45); animation: public-status-pulse 1.4s ease-in-out infinite;"></span>
                    <span style="position: relative; width: 9px; height: 9px; border-radius: 9999px; background: #6ee7b7; box-shadow: 0 0 8px rgba(110, 231, 183, .95);"></span>
                </span>
                Daftar SPMB
            </a>

            @auth
                <a href="{{ $dashboardUrl }}"
                   class="hidden whitespace-nowrap items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:inline-flex xl:px-5 xl:py-2.5 xl:text-sm"
                   style="background: linear-gradient(135deg, #245477, #12304a); box-shadow: 0 8px 18px rgba(18, 48, 74, .25);">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="display: block; width: 15px; height: 15px; flex: 0 0 15px;">
                        <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="hidden whitespace-nowrap items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-black text-white shadow-lg transition hover:-translate-y-0.5 sm:inline-flex xl:px-5 xl:py-2.5 xl:text-sm"
                   style="background: linear-gradient(135deg, #245477, #12304a); box-shadow: 0 8px 18px rgba(18, 48, 74, .25);">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" style="display: block; width: 15px; height: 15px; flex: 0 0 15px;">
                        <path d="M14 5h3.5A1.5 1.5 0 0 1 19 6.5v11a1.5 1.5 0 0 1-1.5 1.5H14" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" />
                        <path d="M4 12h10m0 0-3.5-3.5M14 12 10.5 15.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Masuk
                </a>
            @endauth

            <!-- TOMBOL HAMBURGER (MOBILE & TABLET < LG) -->
            <button type="button"
                    id="mobile-nav-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-blue-100 bg-white text-blue-950 shadow-sm transition hover:bg-orange-50 hover:text-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 lg:hidden cursor-pointer">
                <svg id="mobile-nav-icon-open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="mobile-nav-icon-close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

    </nav>

    <!-- DRAWER NAVIGASI MOBILE & TABLET -->
    <div id="mobile-nav-drawer"
         class="hidden border-t border-blue-100 bg-[#FFFDFC] shadow-xl lg:hidden">
        <div class="mx-auto max-h-[calc(100vh-70px)] max-w-7xl space-y-1.5 overflow-y-auto px-4 py-4 sm:px-6">
            <a href="{{ $baseUrl }}#beranda" data-mobile-nav-link
               class="block rounded-xl px-3.5 py-2.5 text-sm font-bold {{ $activeNav === 'beranda' ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">
                Beranda
            </a>

            <!-- Accordion Profil -->
            <div class="rounded-xl border border-blue-100/70 bg-white/70">
                <button type="button" data-mobile-accordion="profil" aria-expanded="{{ $activeNav === 'profil' ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold {{ $activeNav === 'profil' ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50' }} cursor-pointer">
                    <span>Profil</span>
                    <svg data-accordion-chevron class="h-4 w-4 transition-transform {{ $activeNav === 'profil' ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div data-mobile-submenu="profil" class="{{ $activeNav === 'profil' ? '' : 'hidden' }} space-y-1 px-2 pb-2 pt-1">
                    <a href="{{ route('profil.sekolah') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'profil.sekolah' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Profil Sekolah</a>
                    <a href="{{ $baseUrl }}#tentang" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Tentang Kami</a>
                    <a href="{{ route('profil.visi-misi') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'profil.visi-misi' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Visi &amp; Misi</a>
                    <a href="{{ route('profil.gtk') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'profil.gtk' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">GTK</a>
                </div>
            </div>

            <!-- Accordion Akademik -->
            <div class="rounded-xl border border-blue-100/70 bg-white/70">
                <button type="button" data-mobile-accordion="akademik" aria-expanded="{{ $activeNav === 'akademik' ? 'true' : 'false' }}"
                        class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold {{ $activeNav === 'akademik' ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50' }} cursor-pointer">
                    <span>Akademik</span>
                    <svg data-accordion-chevron class="h-4 w-4 transition-transform {{ $activeNav === 'akademik' ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div data-mobile-submenu="akademik" class="{{ $activeNav === 'akademik' ? '' : 'hidden' }} space-y-1 px-2 pb-2 pt-1">
                    <a href="{{ $baseUrl }}#program" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Ringkasan Akademik</a>
                    <a href="{{ route('akademik.kurikulum') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'akademik.kurikulum' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Kurikulum</a>
                    <a href="{{ route('akademik.kalender') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'akademik.kalender' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Kalender Pendidikan</a>
                    <a href="{{ route('akademik.jadwal') }}" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold {{ $activeSub === 'akademik.jadwal' ? 'bg-orange-50 text-orange-600' : 'text-slate-700 hover:bg-blue-50' }}">Jadwal Pelajaran</a>
                </div>
            </div>

            <!-- Accordion Kegiatan -->
            <div class="rounded-xl border border-blue-100/70 bg-white/70">
                <button type="button" data-mobile-accordion="kegiatan" aria-expanded="false"
                        class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm font-bold text-blue-950 hover:bg-orange-50 cursor-pointer">
                    <span>Kegiatan</span>
                    <svg data-accordion-chevron class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div data-mobile-submenu="kegiatan" class="hidden space-y-1 px-2 pb-2 pt-1">
                    <a href="{{ $baseUrl }}#kegiatan" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Program Sekolah</a>
                    <a href="{{ $baseUrl }}#kegiatan" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Ekstrakurikuler</a>
                    <a href="{{ $baseUrl }}#kegiatan" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Agenda Sekolah</a>
                    <a href="{{ $baseUrl }}#kegiatan" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Pengumuman</a>
                    <a href="{{ $baseUrl }}#kegiatan" data-mobile-nav-link class="block rounded-lg px-3 py-2 text-xs font-bold text-slate-700 hover:bg-blue-50">Galeri Kegiatan</a>
                </div>
            </div>

            <a href="{{ $baseUrl }}#berita" data-mobile-nav-link
               class="block rounded-xl px-3.5 py-2.5 text-sm font-bold text-blue-950 hover:bg-orange-50 hover:text-orange-700">
                Berita
            </a>
            <a href="{{ route('kontak') }}" data-mobile-nav-link
               class="block rounded-xl px-3.5 py-2.5 text-sm font-bold {{ $activeNav === 'kontak' ? 'bg-blue-50 text-blue-700' : 'text-blue-950 hover:bg-orange-50 hover:text-orange-700' }}">
                Kontak
            </a>

            <!-- AKSI MOBILE (< SM) -->
            <div class="grid grid-cols-1 gap-2 border-t border-blue-100 pt-3 sm:hidden">
                <a href="{{ route('pendaftaran.create') }}"
                   class="flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-xs font-black text-white shadow-md"
                   style="background: linear-gradient(135deg, #f97316, #ea580c);">
                    <span aria-hidden="true" style="position: relative; display: inline-flex; width: 14px; height: 14px; flex: 0 0 14px; align-items: center; justify-content: center; border-radius: 9999px; background: rgba(110, 231, 183, .28);">
                        <span style="position: relative; width: 9px; height: 9px; border-radius: 9999px; background: #6ee7b7;"></span>
                    </span>
                    Daftar SPMB Online
                </a>
                @auth
                    <a href="{{ $dashboardUrl }}"
                       class="flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-xs font-black text-white shadow-md"
                       style="background: linear-gradient(135deg, #245477, #12304a);">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-xs font-black text-white shadow-md"
                       style="background: linear-gradient(135deg, #245477, #12304a);">
                        Masuk Portal Akun
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
(() => {
    const header = document.getElementById('public-navbar-header');
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const drawer = document.getElementById('mobile-nav-drawer');
    const iconOpen = document.getElementById('mobile-nav-icon-open');
    const iconClose = document.getElementById('mobile-nav-icon-close');

    if (!header || !toggleBtn || !drawer) return;

    const setOpen = open => {
        drawer.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        iconOpen?.classList.toggle('hidden', open);
        iconClose?.classList.toggle('hidden', !open);
    };

    toggleBtn.addEventListener('click', () => {
        setOpen(drawer.classList.contains('hidden'));
    });

    drawer.querySelectorAll('[data-mobile-accordion]').forEach(btn => {
        btn.addEventListener('click', () => {
            const name = btn.dataset.mobileAccordion;
            const submenu = drawer.querySelector(`[data-mobile-submenu="${name}"]`);
            const chevron = btn.querySelector('[data-accordion-chevron]');
            if (!submenu) return;
            const willOpen = submenu.classList.contains('hidden');
            submenu.classList.toggle('hidden', !willOpen);
            btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            chevron?.classList.toggle('rotate-180', willOpen);
        });
    });

    drawer.querySelectorAll('[data-mobile-nav-link]').forEach(link => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('click', e => {
        if (!drawer.classList.contains('hidden') && !header.contains(e.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
            setOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024 && !drawer.classList.contains('hidden')) {
            setOpen(false);
        }
    });
})();
</script>
