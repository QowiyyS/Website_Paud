@extends('layouts.panel')

@section('title', 'Portal Wali Murid | KB-TK Haquul Yaqin')
@section('page-title', 'Beranda Wali Murid')
@section('page-subtitle', 'Pantau perkembangan ananda, lihat rapor digital, dan perbarui biodata keluarga')

@section('panel-content')
@php
    $jumlahAnak = $anakList->count();
    $jumlahRapor = $anakList->sum(fn ($anak) => $anak->rapor->where('status_rapor', 'diterbitkan')->count());
@endphp

    <!-- HERO BANNER WALI MURID -->
    <section class="overflow-hidden rounded-3xl border border-orange-200/80 bg-white shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-8">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-orange-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-orange-500"></span>
                    Portal Orang Tua &amp; Wali Murid
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-black leading-tight text-blue-950">
                    Selamat Datang, <span class="text-orange-600">{{ $wali->nama_lengkap }}</span>
                </h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                    Pilih profil ananda di bawah untuk membuka rapor perkembangan triwulan yang telah disahkan sekolah atau memperbarui biodata keluarga.
                </p>
            </div>
            <div class="relative hidden min-h-44 lg:col-span-4 lg:block">
                <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Gedung KB-TK Haquul Yaqin" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/25 to-transparent"></div>
            </div>
        </div>
    </section>

    <!-- RINGKASAN SINGKAT -->
    <section class="mt-6 grid grid-cols-2 gap-4">
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-600">Ananda Terhubung</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $jumlahAnak }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Profil anak pada akun wali ini</p>
        </div>
        <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm transition hover:border-orange-300 hover:shadow-md">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Rapor Tersedia</p>
            <p class="mt-2 text-3xl font-black text-blue-950">{{ $jumlahRapor }}</p>
            <p class="mt-3 border-t border-orange-100 pt-2.5 text-xs font-medium text-slate-500">Siap dilihat dan dicetak</p>
        </div>
    </section>

    <!-- DAFTAR PROFIL ANANDA -->
    <section id="daftar-ananda" class="mt-6 rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-7 shadow-sm">
        <div class="mb-5 border-b border-orange-100 pb-4">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Data Keluarga</p>
            <h3 class="mt-0.5 text-lg sm:text-xl font-black text-blue-950">Profil Ananda</h3>
            <p class="mt-0.5 text-xs text-slate-500">Ketuk tombol di bawah nama ananda untuk langsung membuka rapor atau melengkapi biodata.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @forelse($anakList as $anak)
                @php
                    $raporTerbit = $anak->rapor->where('status_rapor', 'diterbitkan');
                    $raporTerbaru = $raporTerbit->first();
                    $raporPending = $anak->rapor->where('status_rapor', '!=', 'diterbitkan');
                    $aInisial = collect(explode(' ', trim($anak->nama_anak ?? 'A')))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                        ->implode('');
                    $isKb = str_starts_with(strtoupper($anak->kelompok ?? ''), 'KB');
                @endphp
                <article class="flex flex-col justify-between rounded-2xl border border-orange-200/70 bg-[#FFF8ED]/40 p-5 transition hover:border-orange-300 hover:bg-white hover:shadow-md">
                    <div>
                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-base font-black {{ $anak->jenis_kelamin === 'L' ? 'bg-blue-950 text-orange-400' : 'bg-orange-500 text-white' }}">
                                {{ $aInisial }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $isKb ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-blue-50 text-blue-900 ring-1 ring-blue-200' }}">
                                        {{ $anak->kelompok }}
                                    </span>
                                    <span class="font-mono text-[11px] font-semibold text-slate-500">NIS {{ $anak->nis }}</span>
                                </div>
                                <h4 class="mt-1 truncate text-base sm:text-lg font-black text-blue-950">{{ $anak->nama_anak }}</h4>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-orange-100 bg-white px-4 py-3">
                            @if($raporTerbit->count() > 0)
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            {{ $raporTerbit->count() }} Rapor Tersedia
                                        </span>
                                        <p class="mt-0.5 text-[11px] text-slate-500">
                                            Terbaru: {{ $raporTerbaru->periode->nama_periode ?? 'Triwulan' }} ({{ $raporTerbaru->periode->tahun_ajaran ?? '' }})
                                        </p>
                                    </div>
                                    @if($raporTerbaru)
                                        <a href="{{ route('rapor.show', $raporTerbaru->id_rapor) }}" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[11px] font-bold text-white hover:bg-emerald-700 transition">
                                            Buka Terbaru
                                        </a>
                                    @endif
                                </div>
                            @elseif($raporPending->count() > 0)
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-700">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    Rapor Sedang Disiapkan
                                </span>
                                <p class="mt-0.5 text-[11px] text-slate-500">Rapor akan tampil otomatis setelah disahkan Kepala Sekolah.</p>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                    <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                    Belum Ada Rapor Terbit
                                </span>
                                <p class="mt-0.5 text-[11px] text-slate-400">Rapor triwulan akan muncul di sini setelah diterbitkan sekolah.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <a href="{{ route('wali.anak.show', $anak->id_anak) }}#rapor" class="inline-flex items-center justify-center rounded-xl bg-blue-950 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-900">
                            Lihat Semua Rapor →
                        </a>
                        <a href="{{ route('wali.anak.show', $anak->id_anak) }}#data-diri" class="inline-flex items-center justify-center rounded-xl border border-orange-200 bg-orange-50 px-4 py-2.5 text-xs font-bold text-orange-700 transition hover:bg-orange-100">
                            Kelola Biodata
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border-2 border-dashed border-orange-200 bg-[#FFF8ED]/50 p-10 text-center lg:col-span-2">
                    <p class="text-sm font-black text-blue-950">Belum Ada Data Ananda Terhubung</p>
                    <p class="mx-auto mt-1.5 max-w-md text-xs leading-6 text-slate-500">
                        Silakan hubungi tata usaha atau guru pendamping kelas untuk menghubungkan akun wali murid Anda dengan profil ananda.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

@endsection
