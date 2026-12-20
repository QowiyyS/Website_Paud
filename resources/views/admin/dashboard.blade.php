@extends('layouts.panel')

@section('title', 'Dashboard Admin | KB-TK Haquul Yaqin')
@section('page-title', 'Dashboard Pimpinan')
@section('page-subtitle', 'Ringkasan akademik, PPDB, dan pengesahan rapor KB-TK Haquul Yaqin')

@section('panel-content')

    <!-- HERO BANNER PIMPINAN -->
    <div class="overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">

            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-8">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-orange-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    Ruang Kerja Pimpinan · Kepala Sekolah &amp; Admin
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-black text-blue-950 leading-tight">
                    Selamat Datang, <span class="text-orange-600">{{ auth()->user()->nama_lengkap }}</span>
                </h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 leading-relaxed">
                    Pantau ringkasan peserta didik, tenaga pendidik, akun wali murid, verifikasi PPDB, serta pengesahan laporan perkembangan KB-TK Haquul Yaqin dalam satu panel terpadu.
                </p>

                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                        Pendaftaran Masuk (PPDB)
                        @if($totalPendaftaranMenunggu > 0)
                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-black text-orange-600">{{ $totalPendaftaranMenunggu }}</span>
                        @endif
                    </a>
                    <a href="{{ route('rapor.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-blue-950 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-blue-900 transition">
                        Kelola Laporan Perkembangan
                        @if($raporMenunggu->count() > 0)
                            <span class="rounded-full bg-orange-500 px-2 py-0.5 text-[10px] font-black text-white">{{ $raporMenunggu->count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.anak.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-orange-200 bg-orange-50/60 px-4 py-2.5 text-xs font-bold text-blue-950 hover:bg-orange-100/70 transition">
                        Data Siswa (KB &amp; TK)
                    </a>
                    <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50/60 px-4 py-2.5 text-xs font-bold text-blue-950 hover:bg-blue-100/70 transition">
                        Akun &amp; Relasi Wali
                    </a>
                </div>
            </div>

            <!-- FOTO SEKOLAH -->
            <div class="relative hidden lg:block lg:col-span-4">
                <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}"
                     alt="Suasana Belajar KB-TK Haquul Yaqin"
                     class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/25 to-transparent"></div>
            </div>

        </div>
    </div>

    <!-- STATISTIK ANGKA UTAMA (4 KPI CARDS) -->
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">Total Siswa</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalSiswa }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">
                KB: <strong class="text-emerald-700">{{ $totalKB }}</strong> · TK: <strong class="text-blue-900">{{ $totalTK }}</strong>
            </p>
        </div>

        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-900">Tenaga Pendidik</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalGuru }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Guru &amp; Staf Pengajar</p>
        </div>

        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Wali Murid</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalWali }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Akun Wali Terdaftar</p>
        </div>

        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-900">Laporan Perkembangan</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalRapor }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Dokumen Penilaian</p>
        </div>
    </div>

    <!-- ANTREAN PENDAFTARAN SISWA BARU -->
    @if($totalPendaftaranMenunggu > 0)
        <div class="mt-6 rounded-3xl border border-orange-300 bg-orange-50/70 p-5 sm:p-6 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm sm:text-base font-black text-blue-950">Pendaftaran Siswa Baru Menunggu Verifikasi ({{ $totalPendaftaranMenunggu }})</h3>
                    <p class="text-xs text-slate-600">Calon peserta didik baru telah mengisi formulir online dan menunggu verifikasi admin.</p>
                </div>
                <a href="{{ route('admin.pendaftaran.index', ['status' => 'menunggu']) }}" class="rounded-xl bg-orange-500 px-4 py-2 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                    Lihat Semua Pendaftar
                </a>
            </div>
            <div class="overflow-hidden rounded-2xl border border-orange-200 bg-white">
                <table class="w-full text-left text-xs sm:text-sm">
                    <tbody class="divide-y divide-orange-100">
                        @foreach($pendaftaranTerbaru->where('status', 'menunggu') as $pt)
                            <tr class="hover:bg-orange-50/40 transition">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-blue-950">{{ $pt->nama_lengkap }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Program: <strong>{{ $pt->program }}</strong> · No. Reg: <span class="font-mono">{{ $pt->nomor_registrasi }}</span> · Wali: {{ $pt->nama_wali_utama }} (+{{ $pt->kontak_utama }})</p>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.pendaftaran.show', $pt->id_pendaftaran) }}" class="inline-flex rounded-xl bg-orange-500 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-orange-600 transition">
                                        Periksa Berkas
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- ANTREAN PENGESAHAN RAPOR -->
    @if($raporMenunggu->count() > 0)
        <div class="mt-6 rounded-3xl border border-amber-300 bg-amber-50/70 p-5 sm:p-6 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm sm:text-base font-black text-blue-950">Menunggu Pengesahan Rapor ({{ $raporMenunggu->count() }})</h3>
                    <p class="text-xs text-slate-600">Rapor telah disusun guru dan siap diperiksa sebelum disahkan ke wali murid.</p>
                </div>
                <a href="{{ route('admin.rapor.index', ['status' => 'diajukan']) }}" class="rounded-xl border border-amber-300 bg-white px-4 py-2 text-xs font-bold text-blue-950 hover:bg-amber-100 transition">
                    Lihat Semua
                </a>
            </div>
            <div class="overflow-hidden rounded-2xl border border-amber-200 bg-white">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-amber-100">
                        @foreach($raporMenunggu as $rm)
                            <tr class="hover:bg-amber-50/40 transition">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-blue-950">{{ $rm->anak->nama_anak }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ $rm->anak->kelompok }} · {{ $rm->periode->nama_periode }} ({{ $rm->periode->tahun_ajaran }}) · Penyusun: {{ $rm->pembuat->nama_lengkap ?? 'Guru' }}</p>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.rapor.show', $rm->id_rapor) }}" class="inline-flex rounded-xl bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition">
                                        Periksa &amp; Setujui
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- DUA KOLOM: DAFTAR GURU & MENU ADMINISTRASI MASTER -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">

        <!-- DAFTAR TENAGA PENGAJAR -->
        <div class="rounded-3xl border border-orange-200/80 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-2">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Tenaga Pengajar</p>
                    <h3 class="text-base font-black text-blue-950">Daftar Guru &amp; Staf</h3>
                </div>
                <a href="{{ route('admin.guru.index') }}" class="rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition">
                    Kelola Semua
                </a>
            </div>
            <div class="divide-y divide-orange-100/80">
                @forelse($daftarGuru as $guru)
                    @php
                        $gInisial = collect(explode(' ', trim($guru->nama_lengkap ?? 'G')))->filter()->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    @endphp
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-black {{ $guru->peran === 'admin' ? 'bg-blue-950 text-orange-400' : 'bg-orange-100 text-orange-700' }}">
                                {{ $gInisial }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-blue-950">{{ $guru->nama_lengkap }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $guru->kode_login }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1 text-[10px] font-bold uppercase {{ $guru->peran === 'admin' ? 'bg-blue-50 text-blue-900 ring-1 ring-blue-200' : 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' }}">
                            {{ $guru->peran === 'admin' ? 'Kepala Sekolah' : ($guru->peran === 'admin_guru' ? 'Guru & Admin' : 'Pendidik') }}
                        </span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-400">Belum ada data tenaga pengajar.</p>
                @endforelse
            </div>
        </div>

        <!-- MENU ADMINISTRASI MASTER -->
        <div class="rounded-3xl border border-orange-200/80 bg-white p-6 shadow-sm">
            <div class="mb-4">
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Akses Cepat</p>
                <h3 class="text-base font-black text-blue-950">Menu Administrasi Master</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach([
                    ['route' => 'admin.anak.index', 'title' => 'Data Siswa (KB & TK)', 'desc' => 'Kelola identitas, NIS, dan kelompok kelas.'],
                    ['route' => 'admin.pengguna.index', 'title' => 'Akun & Relasi Wali', 'desc' => 'Kelola akun dan tautkan wali ke anak.'],
                    ['route' => 'admin.guru.index', 'title' => 'Guru & Staf', 'desc' => 'Tambah akun pengajar dan atur ulang sandi.'],
                    ['route' => 'admin.periode.index', 'title' => 'Periode Tahun Ajaran', 'desc' => 'Atur semester dan periode triwulan rapor.'],
                    ['route' => 'admin.rapor.index', 'title' => 'Pengesahan Rapor', 'desc' => 'Review, setujui, terbitkan, atau revisi.'],
                    ['route' => 'rapor.index', 'title' => 'Laporan Perkembangan', 'desc' => 'Input, edit, pantau, dan cetak rapor siswa.'],
                ] as $card)
                    <a href="{{ route($card['route']) }}" class="group flex items-start justify-between gap-2 rounded-2xl border border-orange-100 bg-[#FFF8ED]/70 p-4 transition hover:border-orange-300 hover:bg-orange-50">
                        <div>
                            <p class="text-xs font-extrabold text-blue-950 group-hover:text-orange-600 transition">{{ $card['title'] }}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-slate-500">{{ $card['desc'] }}</p>
                        </div>
                        <span class="mt-0.5 text-xs font-bold text-orange-500 transition group-hover:translate-x-0.5">→</span>
                    </a>
                @endforeach
            </div>
        </div>

    </div>

@endsection
