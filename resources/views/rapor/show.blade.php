
@extends('layouts.app')

@section('title', 'Laporan Perkembangan Anak | ' . $rapor->anak->nama_anak)

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | Persiapan Data Rapor
    |--------------------------------------------------------------------------
    */

    // Bagian lingkup perkembangan yang benar-benar memiliki isi.
    $daftarBagian = collect($rapor->bagian ?? [])
        ->filter(function ($bagian) {
            return !empty(trim((string) $bagian->judul_bagian))
                || !empty(trim((string) $bagian->isi_narasi))
                || !empty($bagian->lokasi_file)
                || $bagian->dokumentasi->isNotEmpty();
        })
        ->values();

    // Data agama: buang poin kosong dan kelompok yang tidak memiliki poin.
    $dataAgama = collect($rapor->penilaian_agama ?? [])
        ->filter(function ($item) {
            return !empty(trim((string) ($item['item'] ?? '')));
        })
        ->values();

    $kelompokAgama = $dataAgama->groupBy(function ($item) {
        return $item['kelompok'] ?? 'Penilaian Agama';
    });

    // Data karakter.
    $dataKarakter = collect($rapor->karakter ?? [])
        ->filter(function ($item) {
            return !empty(trim((string) ($item['item'] ?? '')));
        })
        ->values();

    // Data tumbuh kembang.
    $dataTumbuhKembang = collect($rapor->tumbuh_kembang ?? [])
        ->filter(function ($item) {
            return !empty(trim((string) ($item['item'] ?? '')));
        })
        ->values();

    // Nomor huruf bagian rapor. Hanya bertambah jika bagian ditampilkan.
    $nomorBagian = 0;

    // Informasi tanda tangan.
    $isKb = str_contains(strtoupper($rapor->anak->kelompok ?? ''), 'KB');
    $namaGuru = $isKb ? 'Miss Tata' : 'Miss Dewi';
    $penyetuju = $rapor->penyetuju;
    $tanggalTerbit = $rapor->diterbitkan_pada
        ?: $rapor->tanggal_rapor
        ?: now();
@endphp

<style>
    .rapor-watermark {
        display: none;
    }

    @media print {
        .rapor-watermark {
            display: block;
            position: fixed;
            z-index: 0;
            top: 50%;
            left: 50%;
            width: 430px;
            height: 430px;
            transform: translate(-50%, -50%);
            opacity: .10;
            object-fit: contain;
        }

        .rapor-paper > *:not(.rapor-watermark) {
            position: relative;
            z-index: 1;
        }

        .rapor-signatures,
        .rapor-signature-block,
        .rapor-content-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
</style>

<div class="relative min-h-screen bg-[#FFF8ED] py-8 px-4 sm:px-6">

    <!-- DEKORASI BACKGROUND -->
    <div class="pointer-events-none fixed -left-20 top-20 -z-0 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl print:hidden"></div>
    <div class="pointer-events-none fixed -right-20 top-1/3 -z-0 h-80 w-80 rounded-full bg-orange-200/50 blur-3xl print:hidden"></div>

    <!-- NAVIGASI DAN CETAK -->
    <div class="relative z-10 mx-auto mb-6 flex max-w-4xl flex-wrap items-center justify-between gap-3 print:hidden">

        <a href="{{ url()->previous() ?: route('rapor.index') }}"
           class="rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-slate-700 shadow-sm ring-1 ring-orange-200 transition hover:bg-orange-50">
            Kembali
        </a>

        <div class="flex items-center gap-3">

            @if($user->isAdmin() || $user->isGuru())
                <a href="{{ route('rapor.edit', $rapor->id_rapor) }}"
                   class="rounded-full bg-blue-50 px-5 py-2.5 text-xs font-extrabold text-blue-700 ring-1 ring-blue-200 transition hover:bg-blue-100">
                    Edit Rapor Ini
                </a>
            @endif

            <button onclick="window.print()"
                    class="flex cursor-pointer items-center gap-2 rounded-full bg-orange-500 px-6 py-2.5 text-xs font-extrabold text-white shadow-md shadow-orange-300 transition hover:bg-orange-600 active:scale-95">
                Cetak Rapor (Print / PDF)
            </button>

        </div>
    </div>

    <!-- NOTIFIKASI STATUS -->
    @if(!$user->isWali() && $rapor->status_rapor !== 'diterbitkan')
        <div class="relative z-10 mx-auto mb-6 flex max-w-4xl flex-col items-start justify-between gap-3 rounded-[2rem] border-2 border-amber-300 bg-amber-50 p-5 text-xs text-amber-900 shadow-sm sm:flex-row sm:items-center print:hidden">

            <div>
                <span class="text-sm font-black">
                    Status Rapor: {{ strtoupper($rapor->status_rapor) }}
                </span>

                <p class="mt-0.5 text-amber-800">
                    Rapor ini belum dipublikasikan oleh Kepala Sekolah, sehingga belum dapat dilihat oleh akun wali murid.
                </p>
            </div>

            @if($user->isAdmin())
                <a href="{{ route('rapor.edit', $rapor->id_rapor) }}"
                   class="shrink-0 rounded-full bg-emerald-600 px-5 py-2 font-extrabold text-white shadow-sm transition hover:bg-emerald-700">
                    Setujui & Publikasikan Sekarang
                </a>
            @endif

        </div>
    @endif

    <!-- LEMBAR RAPOR -->
    <div class="rapor-paper relative z-10 mx-auto max-w-4xl overflow-hidden rounded-[2.5rem] bg-white p-8 shadow-xl ring-1 ring-orange-200/80 sm:p-14 print:rounded-none print:border-none print:p-0 print:shadow-none print:ring-0">

        <img src="{{ asset('images/logo-paud.png') }}"
             alt=""
             aria-hidden="true"
             class="rapor-watermark pointer-events-none">

        <!-- KOP SURAT -->
        <div class="border-b-4 border-double border-slate-900 pb-2 print:border-slate-900">

            <div class="flex items-center gap-3 sm:gap-5">

                <div class="w-16 shrink-0 sm:w-20">
                    <img src="{{ asset('images/logo-yayasan.png') }}"
                         alt="Logo Yayasan Hidayatullah"
                         class="h-16 w-16 object-contain sm:h-20 sm:w-20">
                </div>

                <div class="min-w-0 flex-1 text-center text-slate-900">

                    <h1 class="text-sm font-black uppercase leading-tight tracking-wide sm:text-xl">
                        YAYASAN HIDAYATULLAH HAQQUL YAQIN
                    </h1>

                    <p class="mt-1 text-[9px] font-semibold leading-tight sm:text-xs">
                        SK. Menkumham RI No. : AHU-0015025.AH.01.04. Tahun 2024
                    </p>

                    <p class="text-[9px] font-semibold leading-tight sm:text-xs">
                        Alamat : Jl. Cempaka, No. 15, Salakan, Mertoyudan,
                    </p>

                    <p class="text-[9px] font-semibold leading-tight sm:text-xs">
                        Kec. Mertoyudan, Kabupaten Magelang
                    </p>

                </div>

                <div class="w-16 shrink-0 sm:w-20">
                    <img src="{{ asset('images/logo-paud.png') }}"
                         alt="Logo PAUD Haqqul Yaqin"
                         class="h-16 w-16 object-contain sm:h-20 sm:w-20">
                </div>

            </div>

            <p class="mt-2 text-center text-[8px] font-semibold text-slate-900 sm:text-[11px]">
                Web: www.haqqul yaqin.or.id&nbsp;&nbsp;
                WhatsApp : 081328865303&nbsp;&nbsp;
                Email : humas@haqqulyaqin.or.id
            </p>

        </div>

        <!-- JUDUL RAPOR -->
        <div class="mt-7 text-center">

            <h2 class="text-base font-black uppercase tracking-wide text-slate-900 sm:text-lg">
                LAPORAN CAPAIAN PERKEMBANGAN ANAK
            </h2>

            <p class="mt-1 text-xs font-black uppercase text-blue-800">
                PERIODE: {{ strtoupper($rapor->periode->nama_periode) }}
                | TAHUN AJARAN {{ $rapor->periode->tahun_ajaran }}
            </p>

        </div>

        <!-- BIODATA ANAK -->
        <div class="mt-6 rounded-2xl border-2 border-orange-200 bg-white p-5 text-xs">

            <div class="grid grid-cols-1 gap-x-6 gap-y-2.5 sm:grid-cols-2">

                <div class="flex items-center">
                    <span class="w-32 font-bold text-slate-500">Nama Anak Didik:</span>
                    <span class="text-sm font-black text-blue-950">
                        {{ $rapor->anak->nama_anak }}
                    </span>
                </div>

                <div class="flex items-center">
                    <span class="w-32 font-bold text-slate-500">Nomor Induk (NIS):</span>
                    <span class="font-mono font-black text-slate-800">
                        {{ $rapor->anak->nis }}
                    </span>
                </div>

                <div class="flex items-center">
                    <span class="w-32 font-bold text-slate-500">Kelompok Belajar:</span>
                    <span class="font-black text-orange-600">
                        {{ $rapor->anak->kelompok }}
                    </span>
                </div>

                <div class="flex items-center">
                    <span class="w-32 font-bold text-slate-500">Jenis Kelamin:</span>
                    <span class="font-bold text-slate-800">
                        {{ $rapor->anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </div>

            </div>
        </div>

        <!-- A. LINGKUP PERKEMBANGAN -->
        @if($daftarBagian->isNotEmpty())

            <section class="mt-8 rapor-content-block">

                <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                    {{ chr(65 + $nomorBagian++) }}. Lingkup Perkembangan
                </h2>

                <div class="space-y-4">

                    @foreach($daftarBagian as $bagian)

                        <article class="rapor-content-block border border-black p-4">

                            <h3 class="text-sm font-black text-slate-900">
                                {{ $loop->iteration }}. {{ $bagian->judul_bagian }}
                            </h3>

                            @if($bagian->isi_narasi)

                                <div class="mt-2 whitespace-pre-line text-xs leading-6 text-slate-800">

                                    @if($bagian->jenis_bagian === 'tabel')

                                        @php
                                            $tableRows = preg_split('/\r?\n/', $bagian->isi_narasi);
                                            $tableHeader = array_shift($tableRows);

                                            $tableRows = collect($tableRows)
                                                ->filter(fn ($row) => trim($row) !== '')
                                                ->values();

                                            $tableNote = $tableRows->first(
                                                fn ($row) => str_starts_with(trim($row), 'Catatan:')
                                            );
                                        @endphp

                                        @if($tableHeader)

                                            <table class="w-full border-collapse border border-black">

                                                <thead>
                                                    <tr>
                                                        @foreach(explode('|', $tableHeader) as $sel)
                                                            <th class="border border-black bg-slate-50 p-2 text-left">
                                                                {{ trim($sel) }}
                                                            </th>
                                                        @endforeach
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach($tableRows as $baris)

                                                        @if(!str_starts_with(trim($baris), 'Catatan:'))

                                                            <tr>
                                                                @foreach(explode('|', $baris) as $sel)
                                                                    <td class="border border-black p-2">
                                                                        {{ trim($sel) }}
                                                                    </td>
                                                                @endforeach
                                                            </tr>

                                                        @endif

                                                    @endforeach
                                                </tbody>

                                            </table>

                                        @endif

                                        @if($tableNote)
                                            <p class="mt-2 text-[10px] text-slate-700">
                                                {{ trim($tableNote) }}
                                            </p>
                                        @endif

                                    @else

                                        {{ $bagian->isi_narasi }}

                                    @endif

                                </div>

                            @endif

                            <!-- DOKUMENTASI -->
                            @if($bagian->lokasi_file || $bagian->dokumentasi->isNotEmpty())

                                <div class="mt-4 border-t border-black pt-3">

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                                        @if($bagian->lokasi_file)

                                            <figure class="min-w-0 text-center">

                                                <img src="{{ asset('storage/' . $bagian->lokasi_file) }}"
                                                     alt="Dokumentasi {{ $bagian->judul_bagian }}"
                                                     class="h-32 w-full rounded-lg object-cover object-center sm:h-36">

                                                @if($bagian->caption)
                                                    <figcaption class="mt-2 text-[11px] italic leading-5 text-slate-500">
                                                        {{ $bagian->caption }}
                                                    </figcaption>
                                                @endif

                                            </figure>

                                        @endif

                                        @foreach($bagian->dokumentasi as $dokumentasi)

                                            <figure class="min-w-0 text-center">

                                                <img src="{{ asset('storage/' . $dokumentasi->lokasi_file) }}"
                                                     alt="Dokumentasi {{ $bagian->judul_bagian }}"
                                                     class="h-32 w-full rounded-lg object-cover object-center sm:h-36">

                                                @if($dokumentasi->caption)
                                                    <figcaption class="mt-2 text-[11px] italic leading-5 text-slate-500">
                                                        {{ $dokumentasi->caption }}
                                                    </figcaption>
                                                @endif

                                            </figure>

                                        @endforeach

                                    </div>
                                </div>

                            @endif

                        </article>

                    @endforeach

                </div>
            </section>

        @endif

        <!-- PERKEMBANGAN AGAMA -->
        @if($kelompokAgama->isNotEmpty())

            <section class="mt-8 rapor-content-block">

                <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                    {{ chr(65 + $nomorBagian++) }}. Perkembangan Agama
                </h2>

                @foreach($kelompokAgama as $kelompok => $items)

                    <div class="mb-5 last:mb-0">

                        <h3 class="mb-2 text-xs font-black uppercase text-slate-800">
                            {{ $kelompok }}
                        </h3>

                        <table class="w-full border-collapse border border-black text-xs">

                            <thead class="font-bold">

                                <tr class="bg-white">
                                    <th rowspan="2" class="border border-black p-2">No.</th>

                                    <th rowspan="2" class="border border-black p-2 text-left">
                                        {{ $kelompok === 'Tilawati'
                                            ? 'Tilawati'
                                            : ($kelompok === 'Doa Harian'
                                                ? 'Hafalan Doa'
                                                : 'Hafalan Surat') }}
                                    </th>

                                    <th colspan="4" class="border border-black p-2">
                                        Penilaian
                                    </th>
                                </tr>

                                <tr class="bg-white">
                                    @foreach(['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul'] as $level)
                                        <th class="border border-black p-2">
                                            {{ $level }}
                                        </th>
                                    @endforeach
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($items as $nilai)

                                    <tr>

                                        <td class="border border-black p-2 text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border border-black p-2">
                                            {{ $nilai['item'] }}
                                        </td>

                                        @foreach(['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul'] as $level)

                                            <td class="border border-black p-2 text-center">
                                                {{ ($nilai['nilai'] ?? '') === $level ? '✓' : '' }}
                                            </td>

                                        @endforeach

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @endforeach

                <p class="mt-2 text-[10px] text-slate-700">
                    Mumtaz (Istimewa): 90–100 ·
                    Jayyid Jiddan (Sangat Baik): 80–89 ·
                    Jayyid (Baik): 70–79 ·
                    Maqbul (Cukup): 60–69
                </p>

            </section>

        @endif

        <!-- KARAKTER -->
        @if($dataKarakter->isNotEmpty())

            <section class="mt-8 rapor-content-block">

                <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                    {{ chr(65 + $nomorBagian++) }}. Karakter
                </h2>

                <table class="w-full border-collapse border border-black text-xs">

                    <thead class="font-bold">

                        <tr>
                            <th rowspan="2" class="border border-black p-2">No.</th>

                            <th rowspan="2" class="border border-black p-2 text-left">
                                Bidang Perkembangan Karakter
                            </th>

                            <th colspan="3" class="border border-black p-2">
                                Capaian Perkembangan Anak
                            </th>
                        </tr>

                        <tr>
                            @foreach(['MM', 'C', 'M'] as $nilai)
                                <th class="border border-black p-2">
                                    {{ $nilai }}
                                </th>
                            @endforeach
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($dataKarakter as $item)

                            <tr>

                                <td class="border border-black p-2 text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $item['item'] }}
                                </td>

                                @foreach(['MM', 'C', 'M'] as $nilai)

                                    <td class="border border-black p-2 text-center">
                                        {{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}
                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                <p class="mt-2 text-[10px]">
                    MM: Mulai Muncul · C: Cakap · M: Mahir
                </p>

            </section>

        @endif

        <!-- TUMBUH KEMBANG -->
        @if($dataTumbuhKembang->isNotEmpty())

            <section class="mt-8 rapor-content-block">

                <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                    {{ chr(65 + $nomorBagian++) }}. Tumbuh Kembang Anak
                </h2>

                <table class="w-full border-collapse border border-black text-xs">

                    <thead class="font-bold">

                        <tr>
                            <th rowspan="2" class="border border-black p-2">No.</th>

                            <th rowspan="2" class="border border-black p-2 text-left">
                                Keadaan<br>Tumbuh Kembang
                            </th>

                            <th colspan="3" class="border border-black p-2">
                                Penilaian
                            </th>
                        </tr>

                        <tr>
                            @foreach(['Baik', 'Cukup', 'Kurang'] as $nilai)
                                <th class="border border-black p-2">
                                    {{ $nilai }}
                                </th>
                            @endforeach
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($dataTumbuhKembang as $item)

                            <tr>

                                <td class="border border-black p-2 text-center">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="border border-black p-2">
                                    {{ $item['item'] }}
                                </td>

                                @foreach(['Baik', 'Cukup', 'Kurang'] as $nilai)

                                    <td class="border border-black p-2 text-center">
                                        {{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}
                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                <p class="mt-2 text-[10px]">
                    Keterangan: Baik · Cukup · Kurang
                </p>

            </section>

        @endif

        <!-- REFLEKSI GURU -->
        <section class="mt-8 rapor-content-block">

            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                {{ chr(65 + $nomorBagian++) }}. Refleksi Guru
            </h2>

            <div class="min-h-32 whitespace-pre-line border border-black p-4 text-xs leading-6">
                {{ $rapor->refleksi_guru ?: ' ' }}
            </div>

        </section>

        <!-- REFLEKSI ORANG TUA -->
        <section class="mt-8 rapor-content-block">

            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                {{ chr(65 + $nomorBagian++) }}. Refleksi Orang Tua
            </h2>

            <div style="min-height: 300px"
                 class="whitespace-pre-line border border-black p-4 text-xs leading-6">
                {{ $rapor->refleksi_orang_tua ?: ' ' }}
            </div>

        </section>

        <!-- KETIDAKHADIRAN -->
        <section class="mt-8 rapor-content-block">

            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">
                {{ chr(65 + $nomorBagian++) }}. Ketidakhadiran
            </h2>

            <table class="w-full border-collapse border border-black text-xs">

                <tbody>

                    @foreach([
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'tanpa_keterangan' => 'Tanpa Keterangan'
                    ] as $key => $label)

                        <tr>

                            <td class="border border-black p-2">
                                {{ $label }}
                            </td>

                            <td class="w-28 border border-black p-2 text-center">
                                {{ $rapor->kehadiran[$key] ?? 0 }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </section>

        <!-- TANGGAL DAN TANDA TANGAN -->
        <div class="rapor-signatures mt-14 border-t border-transparent pt-4 text-xs">

            <div class="mb-6 text-right font-semibold text-slate-800">
                Magelang,
                {{ \Carbon\Carbon::parse($tanggalTerbit)->translatedFormat('j F Y') }}
            </div>

            <div class="grid grid-cols-2 gap-8 text-center">

                <!-- ORANG TUA -->
                <div>

                    <p class="font-semibold text-slate-800">
                        Orang Tua/Wali Murid
                    </p>

                    <div class="mx-auto h-20 w-[180px]"></div>

                    <p class="font-semibold text-slate-800">
                        (................................)
                    </p>

                </div>

                <!-- GURU -->
                <div>

                    <p class="font-semibold text-slate-800">
                        Guru Pendamping Kelas,
                    </p>

                    <div class="mx-auto flex h-20 w-[180px] items-center justify-center">

                        @if($isKb)

                            <img src="{{ asset('images/ttd-miss-tata.png') }}"
                                 alt="Tanda tangan Miss Tata"
                                 class="h-20 w-[180px] object-contain object-center">

                        @else

                            <img src="{{ asset('images/ttd-miss-dewi.jpg') }}"
                                 alt="Tanda tangan Miss Dewi"
                                 class="h-20 w-[180px] scale-[0.9] object-contain object-center">

                        @endif

                    </div>

                    <p class="text-sm font-black text-blue-950 underline">
                        {{ $namaGuru }}
                    </p>

                    <p class="mt-0.5 text-[10px] font-semibold text-slate-500">
                        Pendidik PAUD Haqqul Yaqin
                    </p>

                </div>

            </div>

            <!-- KEPALA SEKOLAH -->
            <div class="mx-auto mt-10 max-w-xs text-center">

                <p class="font-semibold text-slate-800">
                    Mengetahui,<br>
                    Kepala Sekolah PAUD Haqqul Yaqin
                </p>

                <div class="mx-auto flex h-20 w-[180px] items-center justify-center">

                    @if($rapor->status_rapor === 'diterbitkan' && $rapor->disetujui_oleh)

                        <img src="{{ asset($penyetuju?->tanda_tangan_path ?: 'images/ttd-bu-nurva.jpeg') }}"
                             alt="Tanda tangan kepala sekolah"
                             class="h-20 w-[180px] scale-110 object-contain object-center">

                    @else

                        <span class="text-[11px] italic text-slate-300">
                            [ Belum Disahkan ]
                        </span>

                    @endif

                </div>

                <p class="text-sm font-black text-blue-950 underline">
                    {{ $penyetuju->nama_lengkap ?? 'Nurva Aghniatri Fadhila, S.Pd.' }}
                </p>

                <p class="mt-0.5 text-[10px] font-semibold text-slate-500">
                    Kepala Sekolah PAUD Haqqul Yaqin
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
