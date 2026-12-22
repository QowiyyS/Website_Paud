@extends('layouts.panel')

@section('title', 'Dashboard Guru | KB-TK Haqqul Yaqin')
@section('page-title', 'Dashboard Pendidik')
@section('page-subtitle', 'Kelola perkembangan anak didik dan penyusunan rapor kelompok ' . $kelompok)

@section('panel-content')

    <!-- HERO BANNER PENDIDIK -->
    <div class="overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-8">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-orange-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    Ruang Kerja Pendidik · Kelompok {{ $kelompok }}
                </span>

                <h2 class="mt-3 text-2xl sm:text-3xl font-black text-blue-950 leading-tight">
                    Selamat Datang, <span class="text-orange-600">{{ $guru->nama_lengkap }}</span>
                </h2>

                <p class="mt-2 max-w-2xl text-sm text-slate-600 leading-relaxed">
                    Susun catatan perkembangan anak didik dengan fleksibel, simpan sebagai draf, atau ajukan kepada Kepala Sekolah untuk disahkan dan diterbitkan ke wali murid.
                </p>

                <div class="mt-5 flex flex-wrap gap-2.5">
                    <a href="{{ route('rapor.create') }}" class="inline-flex items-center rounded-xl bg-orange-500 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                        Input Rapor Baru
                    </a>
                    <a href="{{ route('rapor.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-950 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-blue-900 transition">
                        Daftar Laporan Perkembangan
                    </a>
                </div>
            </div>

            <div class="relative hidden lg:block lg:col-span-4">
                <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Suasana Belajar KB-TK Haqqul Yaqin" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/25 to-transparent"></div>
            </div>
        </div>
    </div>

    <!-- KPI CARDS PENDIDIK -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">Murid Terdaftar</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalSiswa }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Kelompok {{ $kelompok }}</p>
        </div>

        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Rapor Disusun</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $raporSaya }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Dokumen atas nama Anda</p>
        </div>

        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-900">Tahun Ajaran</p>
            <p class="mt-2 text-3xl font-black text-blue-950">2026/2027</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Periode akademik berjalan</p>
        </div>
    </div>

    <!-- DAFTAR ANAK DIDIK -->
    <div class="mt-6 overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-orange-100 px-6 py-5">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Anak Didik</p>
                <h3 class="text-base font-black text-blue-950">Daftar Anak Kelompok {{ $kelompok }}</h3>
            </div>
            <a href="{{ route('rapor.index') }}" class="rounded-xl border border-orange-200 bg-orange-50 px-3.5 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition">
                Lihat Semua Rapor →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-orange-100 bg-[#FFF8ED]/70 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Siswa</th>
                        <th class="px-4 py-3.5">NIS</th>
                        <th class="px-4 py-3.5">Kelompok</th>
                        <th class="px-4 py-3.5">Jenis Kelamin</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-orange-100/60">
                    @forelse($daftarSiswa as $anak)
                        @php
                            $aInisial = collect(explode(' ', trim($anak->nama_anak ?? 'A')))->filter()->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr class="hover:bg-orange-50/40 transition">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-100 text-xs font-black text-orange-700">
                                        {{ $aInisial }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-bold text-blue-950">{{ $anak->nama_anak }}</p>
                                        @if($anak->alamat)
                                            <p class="truncate max-w-xs text-xs text-slate-500">{{ $anak->alamat }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-slate-600">{{ $anak->nis }}</td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ str_starts_with(strtoupper($anak->kelompok ?? ''), 'KB') ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-blue-50 text-blue-900 ring-1 ring-blue-200' }}">
                                    {{ $anak->kelompok }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-slate-600">{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('rapor.create', ['anak' => $anak->id_anak]) }}" class="inline-flex items-center gap-1 rounded-xl bg-orange-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                                    + Input Rapor
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">Belum ada data siswa pada kelompok ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
