@extends('layouts.panel')

@section('title', 'Portal Wali Murid | PAUD Haqqul Yaqin')
@section('page-title', 'Beranda Wali Murid')

@section('panel-content')
@php
    $jumlahAnak = $anakList->count();
    $jumlahRapor = $anakList->sum(fn ($anak) => $anak->rapor->where('status_rapor', 'diterbitkan')->count());
@endphp

<!-- SAMBUTAN -->
<section class="overflow-hidden rounded-[2rem] border-2 border-orange-200/80 bg-white shadow-sm">
    <div class="grid lg:grid-cols-12">
        <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-8">
            <span class="w-fit rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-orange-600">Portal Wali Murid</span>
            <h2 class="mt-3 text-2xl font-black leading-tight text-blue-950 sm:text-3xl">Selamat datang, <span class="text-orange-500">{{ $wali->nama_lengkap }}</span></h2>
            <p class="mt-2 max-w-xl text-sm leading-7 text-slate-600">Pilih profil ananda untuk melihat rapor atau memperbarui data anak.</p>
        </div>
        <div class="relative hidden min-h-44 lg:col-span-4 lg:block">
            <img src="{{ asset('images/paud-haqqul-yaqin.jpg') }}" alt="Gedung PAUD Haqqul Yaqin" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/20 to-transparent"></div>
        </div>
    </div>
</section>

<!-- RINGKASAN SINGKAT -->
<section class="mt-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-orange-500">Anak terhubung</p>
        <p class="mt-2 text-3xl font-black text-blue-950">{{ $jumlahAnak }}</p>
        <p class="mt-2 border-t border-orange-100 pt-2 text-xs text-slate-500">Profil ananda pada akun ini</p>
    </div>
    <div class="rounded-2xl border border-orange-200/80 bg-white p-5 shadow-sm">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-600">Rapor tersedia</p>
        <p class="mt-2 text-3xl font-black text-blue-950">{{ $jumlahRapor }}</p>
        <p class="mt-2 border-t border-orange-100 pt-2 text-xs text-slate-500">Rapor yang siap dilihat dan dicetak</p>
    </div>
</section>

<!-- PILIH ANAK -->
<section id="daftar-ananda" class="mt-8 rounded-[2rem] border border-orange-200/80 bg-white p-6 shadow-sm sm:p-7">
    <div class="mb-5">
        <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-500">Data keluarga</p>
        <h3 class="mt-1 text-xl font-black text-blue-950">Pilih ananda</h3>
        <p class="mt-1 text-sm text-slate-500">Setiap anak memiliki halaman rapor dan data diri masing-masing.</p>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        @forelse($anakList as $anak)
            @php
                $raporTerbit = $anak->rapor->where('status_rapor', 'diterbitkan');
                $raporPending = $anak->rapor->where('status_rapor', '!=', 'diterbitkan');
            @endphp
            <article class="rounded-2xl border border-slate-200 bg-slate-50/60 p-5 transition hover:border-orange-300 hover:shadow-sm sm:p-6">
                <div class="flex items-start gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl {{ $anak->jenis_kelamin === 'L' ? 'bg-blue-100' : 'bg-orange-100' }} text-3xl">
                        {{ $anak->jenis_kelamin === 'L' ? '👦' : '👧' }}
                    </div>
                    <div class="min-w-0">
                        <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-blue-700">{{ $anak->kelompok }}</span>
                        <h4 class="mt-1 truncate text-lg font-black text-blue-950">{{ $anak->nama_anak }}</h4>
                        <p class="text-xs text-slate-500">NIS {{ $anak->nis }}</p>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-white bg-white px-4 py-3">
                    @if($raporTerbit->count() > 0)
                        <p class="text-xs font-bold text-emerald-700">✓ {{ $raporTerbit->count() }} rapor tersedia</p>
                        <p class="mt-1 text-[11px] text-slate-500">Rapor terbaru siap dibuka.</p>
                    @elseif($raporPending->count() > 0)
                        <p class="text-xs font-bold text-amber-700">⏳ Rapor sedang disiapkan</p>
                        <p class="mt-1 text-[11px] text-slate-500">Rapor tampil setelah diterbitkan sekolah.</p>
                    @else
                        <p class="text-xs font-semibold text-slate-500">Belum ada rapor tersedia</p>
                        <p class="mt-1 text-[11px] text-slate-400">Informasi akan muncul setelah rapor diterbitkan.</p>
                    @endif
                </div>

                <div class="mt-4 grid gap-2 sm:grid-cols-[1.2fr_1fr]">
                    <a href="{{ route('wali.anak.show', $anak->id_anak) }}#rapor" class="inline-flex items-center justify-center rounded-xl bg-blue-900 px-4 py-3 text-xs font-black text-white shadow-sm transition hover:bg-blue-950">Lihat Rapor <span class="ml-1">→</span></a>
                    <a href="{{ route('wali.anak.show', $anak->id_anak) }}#data-diri" class="inline-flex items-center justify-center rounded-xl border border-orange-200 bg-orange-50 px-4 py-3 text-xs font-black text-orange-700 transition hover:bg-orange-100">Edit Data</a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border-2 border-dashed border-orange-200 p-10 text-center lg:col-span-2">
                <div class="text-4xl">👶</div>
                <p class="mt-2 text-sm font-black text-blue-950">Belum ada data ananda terhubung</p>
                <p class="mx-auto mt-1 max-w-md text-xs leading-6 text-slate-500">Hubungi tata usaha atau guru pendamping untuk menghubungkan akun wali murid dengan data anak.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection