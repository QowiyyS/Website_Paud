@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-[#FFF8ED]">

    <!-- OVERLAY MOBILE -->
    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR NAVY BIRU GELAP (SELARAS LOGO PAUD & YAYASAN) -->
    <aside id="sidebar" class="fixed left-0 top-0 z-40 flex h-screen w-64 -translate-x-full flex-col bg-blue-950 text-blue-100 shadow-2xl transition-transform duration-200 lg:translate-x-0">

        <!-- IDENTITAS LEMBAGA & LOGO GANDA -->
        <div class="border-b border-blue-900/80 px-4 py-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <div class="flex items-center shrink-0" style="gap: 4px;">
                    <div class="flex items-center justify-center rounded-lg bg-white p-1 shadow-sm" style="width: 30px; height: 30px;">
                        <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan" class="h-full w-full object-contain">
                    </div>
                    <div class="flex items-center justify-center rounded-lg bg-white p-1 shadow-sm" style="width: 30px; height: 30px;">
                        <img src="{{ asset('images/logo-paud.png') }}" alt="Logo KB-TK Haquul Yaqin" class="h-full w-full object-contain">
                    </div>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-[11px] font-black tracking-wide text-white leading-tight">KB-TK HAQUUL YAQIN</p>
                    <p class="mt-0.5 text-[9px] font-bold uppercase tracking-widest text-orange-400">
                        {{ auth()->user()->isAdmin() ? 'Panel Pimpinan' : (auth()->user()->isWali() ? 'Portal Wali Murid' : 'Panel Pendidik') }}
                    </p>
                </div>
            </a>
        </div>

        <!-- NAVIGASI TERSTRUKTUR -->
        <nav class="flex-1 overflow-y-auto px-3 py-4">
            @php
                $isAdmin = auth()->user()->isAdmin();
                if ($isAdmin) {
                    $raporMenungguCount = \App\Models\HeadRaport::where('status_rapor', 'diajukan')->count();
                    $pendaftaranBaruCount = \App\Models\Pendaftaran::where('status', 'menunggu')->count();
                    $menuGroups = [
                        'Utama' => [
                            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'badge' => null],
                            ['label' => 'Pendaftaran Masuk', 'url' => route('admin.pendaftaran.index'), 'active' => request()->routeIs('admin.pendaftaran.*'), 'badge' => $pendaftaranBaruCount],
                        ],
                        'Akademik & Rapor' => [
                            ['label' => 'Pengesahan Rapor', 'url' => route('admin.rapor.index'), 'active' => request()->routeIs('admin.rapor.*'), 'badge' => $raporMenungguCount],
                            ['label' => 'Laporan Perkembangan', 'url' => route('rapor.index'), 'active' => request()->routeIs('rapor.*'), 'badge' => null],
                            ['label' => 'Periode Rapor', 'url' => route('admin.periode.index'), 'active' => request()->routeIs('admin.periode.*'), 'badge' => null],
                        ],
                        'Master Data' => [
                            ['label' => 'Data Siswa (KB & TK)', 'url' => route('admin.anak.index'), 'active' => request()->routeIs('admin.anak.*'), 'badge' => null],
                            ['label' => 'Akun & Relasi Wali', 'url' => route('admin.pengguna.index'), 'active' => request()->routeIs('admin.pengguna.*'), 'badge' => null],
                            ['label' => 'Guru & Staf', 'url' => route('admin.guru.index'), 'active' => request()->routeIs('admin.guru.*'), 'badge' => null],
                        ],
                        'Publik' => [
                            ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null],
                        ],
                    ];
                } elseif (auth()->user()->isWali()) {
                    $menuGroups = [
                        'Portal Wali' => [
                            ['label' => 'Dashboard', 'url' => route('wali.dashboard'), 'active' => request()->routeIs('wali.dashboard'), 'badge' => null],
                            ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null],
                        ],
                    ];
                } else {
                    $guruUser = auth()->user();
                    $guruAnakIds = $guruUser->anakIdsUntukGuru();
                    $raporRevisiCount = \App\Models\HeadRaport::where('status_rapor', 'perlu_revisi')
                        ->where(function ($q) use ($guruAnakIds, $guruUser) {
                            $q->whereIn('id_anak', $guruAnakIds)
                              ->orWhere('dibuat_oleh', $guruUser->id_pengguna);
                        })
                        ->count();
                    $menuGroups = [
                        'Menu Pendidik' => [
                            ['label' => 'Dashboard', 'url' => route('guru.dashboard'), 'active' => request()->routeIs('guru.dashboard'), 'badge' => null],
                            ['label' => 'Laporan Perkembangan', 'url' => route('rapor.index'), 'active' => request()->routeIs('rapor.*'), 'badge' => $raporRevisiCount],
                        ],
                        'Publik' => [
                            ['label' => 'Website Publik', 'url' => route('landing'), 'active' => false, 'badge' => null],
                        ],
                    ];
                }

                $namaUser = auth()->user()->nama_lengkap ?? 'Pengguna';
                $inisial = collect(explode(' ', trim($namaUser)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                    ->implode('');
            @endphp

            <div class="space-y-5">
                @foreach($menuGroups as $groupLabel => $items)
                    <div>
                        <p class="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-widest text-blue-300/60">
                            {{ $groupLabel }}
                        </p>
                        <ul class="flex flex-col space-y-1">
                            @foreach($items as $item)
                                <li>
                                    <a href="{{ $item['url'] }}" @if(!empty($item['blank'])) target="_blank" @endif
                                       class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-semibold transition
                                              {{ $item['active']
                                                  ? 'bg-orange-500 text-white shadow-md'
                                                  : 'text-blue-200 hover:bg-blue-900/80 hover:text-white' }}">
                                        <span class="truncate">{{ $item['label'] }}</span>
                                        @if(!empty($item['badge']))
                                            <span class="rounded-full px-2 py-0.5 text-[10px] font-black {{ $item['active'] ? 'bg-white text-orange-600' : 'bg-orange-500 text-white' }}">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

        <!-- PROFIL PENGGUNA & KELUAR -->
        <div class="border-t border-blue-900/80 bg-blue-900/30 p-4 text-xs">
            <div class="mb-3 flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xs font-black text-white shadow-sm">
                    {{ $inisial }}
                </div>
                <div class="min-w-0">
                    <p class="truncate font-bold text-white">{{ $namaUser }}</p>
                    <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wider text-orange-300">
                        {{ auth()->user()->isAdmin() ? 'Kepala Sekolah' : (auth()->user()->isWali() ? 'Orang Tua / Wali' : 'Pendidik') }}
                    </p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full rounded-xl border border-red-400/30 bg-red-500/10 px-3 py-2 text-center text-xs font-semibold text-red-200 transition hover:bg-red-500 hover:text-white cursor-pointer">
                    Keluar Sistem
                </button>
            </form>
        </div>

    </aside>

    <!-- AREA KONTEN -->
    <div class="lg:pl-64">

        <!-- HEADER TOPBAR -->
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-orange-200/80 bg-[#FFF8ED]/95 px-4 sm:px-6 backdrop-blur-md">
            <div class="flex items-center gap-3 min-w-0">
                <button onclick="toggleSidebar()" class="rounded-xl border border-orange-200 bg-white px-3 py-1.5 text-xs font-bold text-blue-950 shadow-sm hover:bg-orange-50 lg:hidden cursor-pointer">
                    Menu
                </button>
                <div class="min-w-0">
                    <h1 class="truncate text-sm font-black uppercase tracking-wider text-blue-950">@yield('page-title')</h1>
                    @hasSection('page-subtitle')
                        <p class="hidden sm:block truncate text-[11px] font-medium text-slate-500">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <span class="hidden md:inline-flex items-center rounded-full border border-orange-200/80 bg-white px-3 py-1 text-[11px] font-semibold text-slate-600">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-orange-200 bg-white px-3.5 py-1 text-xs font-bold text-orange-600 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    T.A 2026/2027
                </span>
            </div>
        </header>

        <!-- KONTEN -->
        <main class="p-4 sm:p-6 lg:p-8">
            @yield('panel-content')
        </main>

    </div>

</div>

<script>
function toggleSidebar() {
    const s = document.getElementById('sidebar');
    const o = document.getElementById('sidebar-overlay');
    s.classList.toggle('-translate-x-full');
    o.classList.toggle('hidden');
}
</script>
@endsection
