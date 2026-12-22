@extends('layouts.panel')

@section('title', 'Profil Ananda | KB-TK Haqqul Yaqin')
@section('page-title', 'Profil Ananda')
@section('page-subtitle', 'Rapor perkembangan dan biodata ' . $anak->nama_anak)

@section('panel-content')
@php
    $aInisial = collect(explode(' ', trim($anak->nama_anak ?? 'A')))
        ->filter()
        ->take(2)
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->implode('');
    $isKb = str_starts_with(strtoupper($anak->kelompok ?? ''), 'KB');
    $raporList = $anak->rapor->sortByDesc('id_rapor')->values();
    $jumlahTerbit = $raporList->where('status_rapor', 'diterbitkan')->count();
    $defaultTab = ($errors->any() || session('success')) ? 'biodata' : 'rapor';
@endphp

<div class="mx-auto max-w-5xl">

    <!-- TOMBOL KEMBALI -->
    <a href="{{ route('wali.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-orange-200 bg-white px-3.5 py-2 text-xs font-bold text-blue-950 shadow-sm transition hover:bg-orange-50">
        ← Kembali ke Beranda Wali
    </a>

    <!-- HEADER PROFIL ANANDA -->
    <header class="mt-4 overflow-hidden rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-7 shadow-sm">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4 min-w-0">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl text-lg font-black {{ $anak->jenis_kelamin === 'L' ? 'bg-blue-950 text-orange-400' : 'bg-orange-500 text-white' }}">
                    {{ $aInisial }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $isKb ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-blue-50 text-blue-900 ring-1 ring-blue-200' }}">
                            Kelompok {{ $anak->kelompok }}
                        </span>
                        <span class="font-mono text-xs font-semibold text-slate-500">NIS {{ $anak->nis }}</span>
                    </div>
                    <h1 class="mt-1 truncate text-xl sm:text-2xl font-black text-blue-950">{{ $anak->nama_anak }}</h1>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        @if($anak->nama_panggilan) · Panggilan: {{ $anak->nama_panggilan }} @endif
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-orange-100 bg-[#FFF8ED] px-4 py-3 text-xs sm:max-w-xs">
                <p class="font-extrabold text-blue-950">Panduan Singkat</p>
                <p class="mt-1 leading-5 text-slate-600">Pilih tab <strong>Rapor Ananda</strong> untuk membaca atau mencetak rapor, atau tab <strong>Biodata &amp; Keluarga</strong> untuk melengkapi data.</p>
            </div>
        </div>

        <!-- TAB NAVIGASI INTERAKTIF -->
        <div class="mt-6 flex flex-wrap gap-2 border-t border-orange-100 pt-4" role="tablist">
            <button type="button" data-wali-tab="rapor" role="tab"
                class="flex-1 sm:flex-none rounded-xl px-5 py-2.5 text-xs font-extrabold transition cursor-pointer">
                Rapor Ananda
                <span class="ml-1.5 rounded-full bg-white/20 px-2 py-0.5 text-[10px]">{{ $jumlahTerbit }}</span>
            </button>
            <button type="button" data-wali-tab="biodata" role="tab"
                class="flex-1 sm:flex-none rounded-xl px-5 py-2.5 text-xs font-extrabold transition cursor-pointer">
                Biodata &amp; Data Keluarga
            </button>
        </div>
    </header>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mt-5 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
            <p class="font-bold">Periksa kembali isian biodata ananda:</p>
            <ul class="mt-1 list-disc pl-5 text-xs">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ==================== PANEL 1: RAPOR ANANDA ==================== -->
    <section id="rapor" data-wali-panel="rapor" class="mt-5 rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-7 shadow-sm">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-orange-100 pb-4">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Laporan Perkembangan</p>
                <h2 class="mt-0.5 text-lg sm:text-xl font-black text-blue-950">Rapor Digital Ananda</h2>
                <p class="mt-0.5 text-xs text-slate-500">Rapor yang telah disahkan Kepala Sekolah dapat langsung dibuka dan dicetak (PDF/Print).</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200">
                {{ $jumlahTerbit }} rapor siap cetak
            </span>
        </div>

        <div class="space-y-3">
            @forelse($raporList as $rapor)
                @php
                    $terbitAt = $rapor->diterbitkan_pada
                        ? \Carbon\Carbon::parse($rapor->diterbitkan_pada)->locale('id')
                        : ($rapor->dibuat_pada ? \Carbon\Carbon::parse($rapor->dibuat_pada)->locale('id') : null);
                @endphp
                <div class="flex flex-col gap-3 rounded-2xl border border-orange-100 bg-[#FFF8ED]/50 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5 transition hover:border-orange-300 hover:bg-white">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm sm:text-base font-black text-blue-950">
                                {{ $rapor->periode->nama_periode ?? 'Periode Rapor' }}
                            </p>
                            @if($rapor->periode?->tahun_ajaran)
                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-blue-900 ring-1 ring-blue-200">
                                    T.A {{ $rapor->periode->tahun_ajaran }}
                                </span>
                            @endif
                        </div>
                        <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                            @if($rapor->status_rapor === 'diterbitkan')
                                <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Sudah Diterbitkan
                                </span>
                                @if($terbitAt)
                                    <span class="text-slate-400">· {{ $terbitAt->translatedFormat('j F Y') }}</span>
                                @endif
                            @else
                                <span class="inline-flex items-center gap-1.5 font-semibold text-amber-700">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    Sedang dalam tahap pemeriksaan sekolah
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if($rapor->status_rapor === 'diterbitkan')
                            <a href="{{ route('rapor.show', $rapor->id_rapor) }}" class="inline-flex w-full sm:w-auto items-center justify-center rounded-xl bg-blue-950 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-900">
                                Buka &amp; Cetak Rapor →
                            </a>
                        @else
                            <span class="inline-flex w-full sm:w-auto items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-xs font-bold text-amber-800">
                                Menunggu Penerbitan
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border-2 border-dashed border-orange-200 bg-[#FFF8ED]/50 px-5 py-10 text-center">
                    <p class="text-sm font-black text-blue-950">Belum Ada Rapor Tersedia</p>
                    <p class="mx-auto mt-1.5 max-w-md text-xs leading-6 text-slate-500">
                        Rapor triwulan ananda akan otomatis muncul di halaman ini setelah disusun guru dan disahkan oleh Kepala Sekolah.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- ==================== PANEL 2: BIODATA & DATA KELUARGA ==================== -->
    <section id="data-diri" data-wali-panel="biodata" class="mt-5 hidden rounded-3xl border border-orange-200/80 bg-white p-5 sm:p-7 shadow-sm">
        <div class="mb-6 border-b border-orange-100 pb-4">
            <p class="text-[10px] font-extrabold uppercase tracking-wider text-orange-600">Pembaruan Data</p>
            <h2 class="mt-0.5 text-lg sm:text-xl font-black text-blue-950">Biodata Ananda &amp; Data Orang Tua</h2>
            <p class="mt-0.5 text-xs text-slate-500">Orang tua dapat memperbarui informasi kapan saja apabila terdapat perubahan data.</p>
        </div>

        <form action="{{ route('wali.anak.update', $anak->id_anak) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. IDENTITAS ANAK -->
            <div class="rounded-2xl border border-orange-100 bg-[#FFF8ED]/40 p-4 sm:p-5">
                <h3 class="text-sm font-black text-blue-950">1. Identitas Dasar Anak</h3>
                <p class="mt-0.5 text-xs text-slate-500">Informasi identitas utama ananda di sekolah.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <label class="text-xs font-bold text-slate-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                        <input name="nama_anak" required value="{{ old('nama_anak', $anak->nama_anak) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Nomor Induk Siswa (NIS)
                        <input disabled value="{{ $anak->nis }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 font-mono text-sm font-normal text-slate-500">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Nama Panggilan
                        <input name="nama_panggilan" value="{{ old('nama_panggilan', $anak->nama_panggilan) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Jenis Kelamin
                        <select name="jenis_kelamin"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                            <option value="L" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Tempat Lahir
                        <input name="tempat_lahir" value="{{ old('tempat_lahir', $anak->tempat_lahir) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Tanggal Lahir
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $anak->tanggal_lahir) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Usia
                        <input name="usia" value="{{ old('usia', $anak->usia) }}" placeholder="Contoh: 5 tahun"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700 sm:col-span-2">
                        Alamat Tempat Tinggal
                        <textarea name="alamat" rows="2"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">{{ old('alamat', $anak->alamat) }}</textarea>
                    </label>
                </div>
            </div>

            <!-- 2. KESEHATAN & KEBIASAAN -->
            <div class="rounded-2xl border border-orange-100 bg-[#FFF8ED]/40 p-4 sm:p-5">
                <h3 class="text-sm font-black text-blue-950">2. Informasi Fisik, Kesehatan &amp; Kebiasaan</h3>
                <p class="mt-0.5 text-xs text-slate-500">Membantu guru memberikan perhatian dan pendampingan terbaik di sekolah.</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <label class="text-xs font-bold text-slate-700">
                        Berat Badan
                        <input name="berat_badan" value="{{ old('berat_badan', $anak->berat_badan) }}" placeholder="Contoh: 16 kg"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Tinggi Badan
                        <input name="tinggi_badan" value="{{ old('tinggi_badan', $anak->tinggi_badan) }}" placeholder="Contoh: 105 cm"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Lingkar Kepala
                        <input name="lingkar_kepala" value="{{ old('lingkar_kepala', $anak->lingkar_kepala) }}" placeholder="Contoh: 50 cm"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Anak ke-
                        <input type="number" min="1" name="anak_ke" value="{{ old('anak_ke', $anak->anak_ke) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Jumlah Saudara
                        <input type="number" min="0" name="jumlah_saudara" value="{{ old('jumlah_saudara', $anak->jumlah_saudara) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Cita-cita
                        <input name="cita_cita" value="{{ old('cita_cita', $anak->cita_cita) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Hobi
                        <input name="hobby" value="{{ old('hobby', $anak->hobby) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Makanan yang Dihindari / Alergi
                        <input name="makanan_dihindari" value="{{ old('makanan_dihindari', $anak->makanan_dihindari) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700">
                        Minuman yang Dihindari
                        <input name="minuman_dihindari" value="{{ old('minuman_dihindari', $anak->minuman_dihindari) }}"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                    </label>

                    <label class="text-xs font-bold text-slate-700 sm:col-span-2 lg:col-span-3">
                        Riwayat Penyakit / Catatan Kesehatan
                        <textarea name="riwayat_penyakit" rows="2"
                            class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">{{ old('riwayat_penyakit', $anak->riwayat_penyakit) }}</textarea>
                    </label>
                </div>
            </div>

            <!-- 3. DATA ORANG TUA (AYAH & IBU) -->
            @foreach(['ayah' => '3. Data Ayah', 'ibu' => '4. Data Ibu'] as $waliKey => $sectionHeading)
                <div class="rounded-2xl border border-orange-100 bg-[#FFF8ED]/40 p-4 sm:p-5">
                    <h3 class="text-sm font-black text-blue-950">{{ $sectionHeading }}</h3>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="text-xs font-bold text-slate-700">
                            Nama Lengkap
                            <input name="nama_{{ $waliKey }}" value="{{ old('nama_'.$waliKey, $anak->{'nama_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            Tempat / Tanggal Lahir
                            <input name="ttl_{{ $waliKey }}" value="{{ old('ttl_'.$waliKey, $anak->{'ttl_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            Pekerjaan
                            <input name="pekerjaan_{{ $waliKey }}" value="{{ old('pekerjaan_'.$waliKey, $anak->{'pekerjaan_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            Pendidikan Terakhir
                            <input name="pendidikan_{{ $waliKey }}" value="{{ old('pendidikan_'.$waliKey, $anak->{'pendidikan_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            Pendapatan
                            <input name="pendapatan_{{ $waliKey }}" value="{{ old('pendapatan_'.$waliKey, $anak->{'pendapatan_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            Usia
                            <input name="usia_{{ $waliKey }}" value="{{ old('usia_'.$waliKey, $anak->{'usia_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700">
                            No. Telepon / WhatsApp
                            <input name="no_hp_{{ $waliKey }}" value="{{ old('no_hp_'.$waliKey, $anak->{'no_hp_'.$waliKey}) }}"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">
                        </label>

                        <label class="text-xs font-bold text-slate-700 sm:col-span-2">
                            Alamat
                            <textarea name="alamat_{{ $waliKey }}" rows="2"
                                class="mt-1.5 w-full rounded-xl border border-orange-200 bg-white px-3.5 py-2.5 text-sm font-normal text-slate-800 focus:border-orange-400 focus:outline-none">{{ old('alamat_'.$waliKey, $anak->{'alamat_'.$waliKey}) }}</textarea>
                        </label>
                    </div>
                </div>
            @endforeach

            <!-- TOMBOL SIMPAN -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-orange-100 pt-5">
                <p class="text-xs text-slate-500">Pastikan data yang diisi sudah sesuai sebelum menyimpan.</p>
                <button type="submit" class="w-full sm:w-auto rounded-xl bg-orange-500 px-6 py-3 text-xs font-extrabold text-white shadow-sm transition hover:bg-orange-600 cursor-pointer">
                    Simpan Perubahan Biodata
                </button>
            </div>
        </form>
    </section>

</div>

@push('scripts')
<script>
(() => {
    const tabs = document.querySelectorAll('[data-wali-tab]');
    const panels = document.querySelectorAll('[data-wali-panel]');
    if (!tabs.length) return;

    const activateTab = name => {
        tabs.forEach(btn => {
            const active = btn.dataset.waliTab === name;
            btn.classList.toggle('bg-blue-950', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('bg-[#FFF8ED]', !active);
            btn.classList.toggle('text-blue-950', !active);
            btn.classList.toggle('border', !active);
            btn.classList.toggle('border-orange-200', !active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach(panel => {
            panel.classList.toggle('hidden', panel.dataset.waliPanel !== name);
        });
    };

    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.waliTab;
            activateTab(target);
            history.replaceState(null, '', target === 'biodata' ? '#data-diri' : '#rapor');
        });
    });

    const hash = window.location.hash;
    if (hash === '#data-diri') {
        activateTab('biodata');
    } else if (hash === '#rapor') {
        activateTab('rapor');
    } else {
        activateTab(@json($defaultTab));
    }
})();
</script>
@endpush
@endsection
