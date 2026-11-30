@extends('layouts.panel')

@section('title', 'Dashboard Guru | PAUD Haqqul Yaqin')
@section('page-title', 'Dashboard')

@section('panel-content')

    <div class="overflow-hidden rounded-[2rem] border-2 border-orange-200/80 bg-white shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-8">
                <span class="w-fit rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-orange-600">
                    Ruang Kerja Pendidik
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-black text-blue-950 leading-tight">
                    Selamat datang, <span class="text-orange-500">{{ $guru->nama_lengkap }}</span>
                </h2>
                <p class="mt-2 max-w-2xl text-sm text-slate-600 leading-relaxed">
                    Susun catatan perkembangan anak, simpan sebagai draf, atau ajukan ke Kepala Sekolah. Penerbitan rapor hanya dilakukan Kepala Sekolah.
                </p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('rapor.index') }}" class="rounded-full bg-blue-900 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-blue-950 transition">
                        Daftar Rapor
                    </a>
                    <a href="{{ route('rapor.create') }}" class="rounded-full bg-orange-500 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-orange-600 transition">
                        Input Rapor Baru
                    </a>
                </div>
            </div>
            <div class="relative hidden lg:block lg:col-span-4">
                <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Suasana Belajar PAUD Haqqul Yaqin" class="h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/20 to-transparent"></div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">Murid Terdaftar</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $totalSiswa }}</p>
            <p class="mt-2 border-t border-orange-100 pt-2 text-xs font-medium text-slate-500">Kelompok KB dan TK</p>
        </div>
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-600">Rapor Disusun</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $raporSaya }}</p>
            <p class="mt-2 border-t border-orange-100 pt-2 text-xs font-medium text-slate-500">Dokumen atas nama Anda</p>
        </div>
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-600">Tahun Ajaran</p>
            <p class="mt-2 text-3xl font-black text-blue-950">2026/2027</p>
            <p class="mt-2 border-t border-orange-100 pt-2 text-xs font-medium text-slate-500">Periode berjalan</p>
        </div>
    </div>

    <div class="mt-8 rounded-[2rem] border border-orange-200/80 bg-white p-6 shadow-sm">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-500">Anak Didik</p>
                <h3 class="text-base font-black text-blue-950">Daftar anak dan input rapor</h3>
            </div>
            <a href="{{ route('rapor.index') }}" class="text-xs font-bold text-orange-700 hover:underline">Lihat semua rapor</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-orange-100 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-3 py-3 font-semibold">NIS</th>
                        <th class="px-3 py-3 font-semibold">Nama</th>
                        <th class="px-3 py-3 font-semibold">Kelompok</th>
                        <th class="px-3 py-3 font-semibold">Jenis kelamin</th>
                        <th class="px-3 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-orange-50">
                    @forelse($daftarSiswa as $anak)
                        <tr class="hover:bg-orange-50/40">
                            <td class="px-3 py-3 font-mono text-xs text-slate-500">{{ $anak->nis }}</td>
                            <td class="px-3 py-3">
                                <p class="font-bold text-blue-950">{{ $anak->nama_anak }}</p>
                                <p class="text-xs text-slate-500">{{ $anak->alamat }}</p>
                            </td>
                            <td class="px-3 py-3 text-slate-700">{{ $anak->kelompok }}</td>
                            <td class="px-3 py-3 text-slate-700">{{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="px-3 py-3 text-right">
                                <a href="{{ route('rapor.create', ['anak' => $anak->id_anak]) }}" class="rounded-full bg-orange-500 px-4 py-1.5 text-xs font-bold text-white hover:bg-orange-600">
                                    Input Rapor
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-sm text-slate-400">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
