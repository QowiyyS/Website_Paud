@extends('layouts.app')

@section('title', 'Kontak | KB-TK Haqqul Yaqin')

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
        50% { transform: translateY(-9px) rotate(6deg); }
    }

    @keyframes twinkle {
        0%, 100% { opacity: .32; transform: scale(.85) rotate(0deg); }
        50% { opacity: .95; transform: scale(1.15) rotate(18deg); }
    }

    .float-soft { animation: float-soft 4.5s ease-in-out infinite; }
    .float-soft-delay { animation: float-soft 5.5s ease-in-out 1s infinite; }
    .twinkle { display: inline-block; animation: twinkle 3.3s ease-in-out infinite; }
    .twinkle-delay { display: inline-block; animation: twinkle 4s ease-in-out 1.2s infinite; }

    @media (prefers-reduced-motion: reduce) {
        .hero-fade-up,
        .hero-fade-up.is-visible {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
        }
    }

    html,
    body {
        margin: 0;
        min-height: 100%;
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

    .nav-dropdown>a {
        white-space: nowrap;
        transition: transform 180ms ease, background-color 180ms ease, color 180ms ease;
    }

    .nav-dropdown>a:hover {
        transform: translateX(6px);
    }

    .contact-item {
        transition: background-color 200ms ease, transform 200ms ease;
    }

    .contact-item:hover {
        background-color: #F8FAFC;
        transform: translateX(4px);
    }

    .map-frame {
        height: 220px;
        min-height: 220px;
        flex: none;
    }

    @media (max-width: 767px) {
        .map-frame {
            height: 200px;
            min-height: 200px;
        }
    }
</style>

@include('partials.public-navbar', ['activeNav' => 'kontak'])

<!-- ================= KONTEN KONTAK ================= -->
<main class="relative flex flex-col justify-center overflow-hidden bg-[#FFF8ED] px-5 py-14 sm:px-8 lg:py-20"
    style="min-height: calc(100vh - 124px);">

    <!-- AKSEN KECIL SAMPING -->
    <span aria-hidden="true" class="float-soft pointer-events-none absolute hidden select-none lg:block" style="left: 3.8%; top: 18%; font-size: 20px; color: #fb923c;">✦</span>
    <span aria-hidden="true" class="twinkle-delay pointer-events-none absolute hidden select-none lg:block" style="left: 2.8%; bottom: 20%; font-size: 14px; color: #60a5fa;">✦</span>
    <span aria-hidden="true" class="twinkle pointer-events-none absolute hidden select-none lg:block" style="right: 3.8%; top: 16%; font-size: 19px; color: #60a5fa;">✦</span>
    <span aria-hidden="true" class="float-soft-delay pointer-events-none absolute hidden select-none lg:block" style="right: 3%; bottom: 22%; font-size: 15px; color: #fb923c;">✦</span>

    <div class="mx-auto w-full max-w-7xl">

        <!-- JUDUL -->
        <div class="mb-10">
            <h2 class="hero-fade-up scroll-replay mt-2 text-3xl font-extrabold text-blue-950 sm:text-4xl">
                Hubungi Kami
            </h2>

            <p class="hero-fade-up scroll-replay mt-3 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base" style="animation-delay: .14s;">
                Silakan hubungi kami melalui informasi kontak berikut
                atau kunjungi lokasi KB-TK Haqqul Yaqin.
            </p>
        </div>

        <!-- KONTAK DAN MAPS -->
        <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-2 lg:gap-10">

            <!-- KOLOM KIRI: INFORMASI KONTAK -->
            <section class="hero-fade-up scroll-replay h-full rounded-2xl border border-blue-100 bg-white p-6 shadow-sm sm:p-8" style="animation-delay: .22s;">

                <h3 class="border-b border-slate-100 pb-4 text-lg font-extrabold text-blue-950">
                    Informasi Kontak
                </h3>

                <div class="mt-3 divide-y divide-slate-100">

                    <!-- WHATSAPP -->
                    <a href="https://wa.me/6281225852505"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="contact-item flex items-center gap-4 rounded-xl px-3 py-4">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                            <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                <path d="M20 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.2A8.5 8.5 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 8.5c.4 2.7 2.8 5.1 5.5 5.5l1.2-1.2 2 .8c-.2 1.2-1.2 2-2.5 2-3.8-.4-6.8-3.4-7.2-7.2 0-1.3.8-2.3 2-2.5l.8 2L8 8.5Z" fill="currentColor" />
                            </svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-medium text-slate-500">Telepon / WhatsApp</span>
                            <span class="mt-1 block text-sm font-bold text-blue-950 sm:text-base">+62 812-2585-2505</span>
                        </span>

                        <span class="text-lg text-slate-400">↗</span>
                    </a>

                    <!-- INSTAGRAM -->
                    <a href="https://www.instagram.com/paudhaqqulyaqin/" target="_blank" rel="noopener noreferrer" aria-label="Buka akun Instagram KB-TK Haqqul Yaqin" class="contact-item flex items-center gap-4 rounded-xl px-3 py-4 transition hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-orange-400">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                            <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8" />
                                <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" />
                            </svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-medium text-slate-500">Instagram</span>
                            <span class="mt-1 block text-sm font-bold text-blue-950 sm:text-base">@paudhaqqulyaqin</span>
                        </span>
                    </a>

                    <!-- TIKTOK -->
                    <a href="https://www.tiktok.com/@paudhaqqulyaqin" target="_blank" rel="noopener noreferrer" aria-label="Buka akun TikTok KB-TK Haqqul Yaqin" class="contact-item flex items-center gap-4 rounded-xl px-3 py-4 transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-400">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                            <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                <path d="M14 3v11.2a4.2 4.2 0 1 1-3.5-4.1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14 3c.4 2.7 2.1 4.5 5 4.8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-medium text-slate-500">TikTok</span>
                            <span class="mt-1 block text-sm font-bold text-blue-950 sm:text-base">@paudhaqqulyaqin</span>
                        </span>
                    </a>

                    <!-- EMAIL -->
                    <a href="mailto:humas@haqqulyaqin.or.id"
                        class="contact-item flex items-center gap-4 rounded-xl px-3 py-4">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-700">
                            <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8" />
                                <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-medium text-slate-500">Email</span>
                            <span class="mt-1 block break-all text-sm font-bold text-blue-950 sm:text-base">humas@haqqulyaqin.or.id</span>
                        </span>

                        <span class="text-lg text-slate-400">↗</span>
                    </a>

                    <!-- KEPALA SEKOLAH -->
                    <div class="contact-item flex items-center gap-4 rounded-xl px-3 py-4">

                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-800">
                            <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                                <path d="M5 20c0-3.9 3.1-6.5 7-6.5s7 2.6 7 6.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-medium text-slate-500">Kepala Sekolah</span>
                            <span class="mt-1 block text-sm font-bold text-blue-950 sm:text-base">Nurva Aghniarti, S.Pd.</span>
                        </span>
                    </div>

                </div>
            </section>

            <!-- KOLOM KANAN: LOKASI / MAPS -->
            <section class="hero-fade-up scroll-replay flex h-full flex-col overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm" style="animation-delay: .32s;">

                <div class="px-6 pb-6 pt-6 sm:px-8 sm:pb-7 sm:pt-8">
                    <h3 class="text-lg font-extrabold text-blue-950">
                        Lokasi Sekolah
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-600">
                        KB-TK Haqqul Yaqin
                    </p>

                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Jln. Cempaka RT. 01 RW. 01, Mertoyudan,
                        Kecamatan Mertoyudan, Kabupaten Magelang.
                    </p>
                </div>

                <div class="map-frame mx-6 mb-6 overflow-hidden rounded-xl border border-slate-200 sm:mx-8 sm:mb-8">
                    <iframe
                        title="Peta lokasi KB-TK Haqqul Yaqin"
                        src="https://maps.google.com/maps?q=PAUD%20Haqqul%20Yaqin%20Mertoyudan%20Magelang&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="mt-auto border-t border-slate-100 px-6 py-4 sm:px-8">
                    <a href="https://www.google.com/maps/search/?api=1&query=PAUD+Haqqul+Yaqin+Mertoyudan+Magelang"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 transition hover:text-orange-600">
                        Buka di Google Maps
                        <span>↗</span>
                    </a>
                </div>

            </section>

        </div>

    </div>
</main>

<!-- ================= FOOTER ================= -->
<footer class="m-0 bg-blue-950 px-6 py-6 text-center text-xs text-blue-300">
    <div class="hero-fade-up scroll-replay">
        <p>
            &copy; {{ date('Y') }} KB-TK Haqqul Yaqin. All rights reserved.
        </p>
        <p class="mt-2 font-medium text-blue-200">
            Belajar • Bermain • Bertumbuh
        </p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const revealItems = document.querySelectorAll('.scroll-replay');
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