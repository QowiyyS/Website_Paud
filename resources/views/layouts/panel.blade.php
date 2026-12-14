@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-[#FFF8ED]" id="panel-root">

    <!-- OVERLAY MOBILE & TABLET -->
    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR BIRU GELAP -->
    <aside id="sidebar" class="fixed left-0 top-0 z-40 flex h-screen w-64 max-w-[82vw] -translate-x-full flex-col bg-blue-950 text-blue-100 shadow-xl transition-transform duration-200 lg:translate-x-0">

        <!-- LOGO & IDENTITAS -->
        <div class="flex items-center justify-between gap-2 border-b border-blue-900/80 px-4 py-4 sm:px-5 sm:py-5">
            <a href="{{ route('landing') }}" class="flex min-w-0 items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-sm">
                    <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="h-full w-full object-contain">
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-black leading-tight tracking-wide text-white">PAUD HAQQUL YAQIN</p>
                    <p class="mt-0.5 truncate text-[9px] font-bold tracking-widest text-orange-400">
                        {{ auth()->user()->isAdmin() ? 'PANEL ADMINISTRASI' : (auth()->user()->isWali() ? 'PORTAL WALI MURID' : 'PANEL PENDIDIK') }}
                    </p>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar()" aria-label="Tutup sidebar" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-blue-200 hover:bg-blue-900 hover:text-white lg:hidden">
                ✕
            </button>
        </div>

        <!-- NAVIGASI -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 sm:py-5" aria-label="Menu Panel">
            @php
                $isAdmin = auth()->user()->isAdmin();
                if ($isAdmin) {
                    $raporMenungguCount = \App\Models\HeadRaport::where('status_rapor', 'diajukan')->count();
                    $pendaftaranBaruCount = \App\Models\Pendaftaran::where('status', 'menunggu')->count();
                    $menu = [
                        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'badge' => null],
                        ['label' => 'Pendaftaran Masuk', 'url' => route('admin.pendaftaran.index'), 'active' => request()->routeIs('admin.pendaftaran.*'), 'badge' => $pendaftaranBaruCount],
                        ['label' => 'Data Siswa (KB & TK)', 'url' => route('admin.anak.index'), 'active' => request()->routeIs('admin.anak.*'), 'badge' => null],
                        ['label' => 'Akun & Relasi Wali', 'url' => route('admin.pengguna.index'), 'active' => request()->routeIs('admin.pengguna.*'), 'badge' => null],
                        ['label' => 'Guru & Staf', 'url' => route('admin.guru.index'), 'active' => request()->routeIs('admin.guru.*'), 'badge' => null],
                        ['label' => 'Periode Rapor', 'url' => route('admin.periode.index'), 'active' => request()->routeIs('admin.periode.*'), 'badge' => null],
                        ['label' => 'Pengesahan Rapor', 'url' => route('admin.rapor.index'), 'active' => request()->routeIs('admin.rapor.*'), 'badge' => $raporMenungguCount],
                        ['label' => 'Rapor Triwulan', 'url' => route('rapor.index'), 'active' => request()->routeIs('rapor.*'), 'badge' => null],
                        ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null, 'blank' => true],
                    ];
                } elseif (auth()->user()->isWali()) {
                    $menu = [
                        ['label' => 'Dashboard', 'url' => route('wali.dashboard'), 'active' => request()->routeIs('wali.dashboard'), 'badge' => null],
                        ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null, 'blank' => true],
                    ];
                } else {
                    $menu = [
                        ['label' => 'Dashboard', 'url' => route('guru.dashboard'), 'active' => request()->routeIs('guru.dashboard'), 'badge' => null],
                        ['label' => 'Rapor Triwulan', 'url' => route('rapor.index'), 'active' => request()->routeIs('rapor.*'), 'badge' => null],
                        ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null, 'blank' => true],
                    ];
                }
            @endphp
            <ul class="flex flex-col space-y-1">
                @foreach($menu as $item)
                    <li>
                        <a href="{{ $item['url'] }}" @if(!empty($item['blank'])) target="_blank" @endif
                           class="flex items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition sm:px-4 sm:py-3
                                  {{ $item['active']
                                      ? 'bg-orange-500 text-white shadow-md shadow-orange-950/30'
                                      : 'text-blue-200 hover:bg-blue-900 hover:text-white' }}">
                            <span class="truncate">{{ $item['label'] }}</span>
                            @if(!empty($item['badge']))
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-bold {{ $item['active'] ? 'bg-white text-orange-600' : 'bg-orange-500 text-white' }}">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <!-- PENGGUNA & KELUAR -->
        <div class="border-t border-blue-900/80 bg-blue-900/40 p-4 text-xs">
            <div class="mb-3 px-1">
                <p class="truncate font-bold text-white">{{ auth()->user()->nama_lengkap }}</p>
                <p class="mt-0.5 truncate text-[10px] font-semibold uppercase tracking-wider text-orange-300">
                    {{ auth()->user()->isAdmin() ? 'Kepala Sekolah' : (auth()->user()->isWali() ? 'Orang Tua / Wali Murid' : 'Pendidik') }}
                </p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full cursor-pointer rounded-xl border border-red-400/30 bg-red-500/10 px-3 py-2.5 text-left font-semibold text-red-300 transition hover:bg-red-500 hover:text-white">
                    Keluar Sistem
                </button>
            </form>
        </div>

    </aside>

    <!-- AREA KONTEN UTAMA (OTOMATIS MENYESUAIKAN SAAT SIDEBAR DIBUKA / DITUTUP) -->
    <div id="panel-content-wrap" class="min-w-0 transition-[padding] duration-200 lg:pl-64">

        <!-- HEADER PANEL -->
        <header class="sticky top-0 z-20 flex min-h-16 items-center justify-between gap-2 border-b-2 border-orange-200/70 bg-[#FFF8ED]/95 px-4 py-2.5 backdrop-blur-md sm:px-6">
            <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                <button type="button" onclick="toggleSidebar()" aria-label="Buka atau tutup menu samping" class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-orange-200 bg-white text-blue-950 shadow-sm transition hover:bg-orange-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="truncate text-xs font-black uppercase tracking-wider text-blue-950 sm:text-sm">@yield('page-title')</h1>
                </div>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <span class="rounded-full border border-orange-200 bg-white px-2.5 py-1 text-[10px] font-bold text-orange-600 shadow-sm sm:px-3.5 sm:text-xs">
                    <span class="hidden sm:inline">Tahun Ajaran </span>2026/2027
                </span>
            </div>
        </header>

        <!-- KONTEN -->
        <main class="min-w-0 p-4 sm:p-6 lg:p-8">
            @yield('panel-content')
        </main>

    </div>

</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const wrap = document.getElementById('panel-content-wrap');
    if (!sidebar || !wrap) return;

    const isDesktop = window.innerWidth >= 1024;

    if (isDesktop) {
        const collapsed = sidebar.classList.toggle('lg:-translate-x-full');
        wrap.classList.toggle('lg:pl-64', !collapsed);
        wrap.classList.toggle('lg:pl-0', collapsed);
    } else {
        const closed = sidebar.classList.toggle('-translate-x-full');
        overlay?.classList.toggle('hidden', closed);
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && window.innerWidth < 1024) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
        }
    }
});

window.addEventListener('resize', () => {
    const overlay = document.getElementById('sidebar-overlay');
    if (window.innerWidth >= 1024) {
        overlay?.classList.add('hidden');
    }
});
</script>
@endsection
