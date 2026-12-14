@extends('layouts.app')

@section('title', 'Laporan Perkembangan Anak | ' . $rapor->anak->nama_anak)

@section('content')
<style>
    .rapor-watermark { display: none; }

    /* ================= ATURAN KHUSUS CETAK KERTAS RAPOR (A4) ================= */
    @media print {
        @page {
            size: A4 portrait;
            margin: 14mm 16mm;
        }

        body {
            background: #ffffff !important;
            color: #0f172a !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .rapor-outer {
            background: #ffffff !important;
            padding: 0 !important;
            min-height: 0 !important;
        }

        .rapor-paper {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .rapor-watermark {
            display: block !important;
            position: fixed;
            z-index: 0;
            top: 50%;
            left: 50%;
            width: 420px;
            height: 420px;
            transform: translate(-50%, -50%);
            opacity: .10;
            object-fit: contain;
        }

        .rapor-paper > *:not(.rapor-watermark) {
            position: relative;
            z-index: 1;
        }

        /* Paksa layout kertas A4 resmi (tidak berubah menjadi layout mobile saat dicetak dari HP/tablet) */
        .rapor-kop-logo {
            width: 72px !important;
            height: 72px !important;
        }

        .rapor-kop-title {
            font-size: 15pt !important;
        }

        .rapor-kop-sub {
            font-size: 9pt !important;
        }

        .rapor-biodata-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.45rem 1.5rem !important;
        }

        .rapor-biodata-row {
            display: flex !important;
            flex-direction: row !important;
            align-items: baseline !important;
            gap: 0.5rem !important;
        }

        .rapor-biodata-label {
            width: 128px !important;
            flex-shrink: 0 !important;
        }

        .rapor-table-wrap {
            overflow: visible !important;
        }

        .rapor-table-wrap table {
            min-width: 0 !important;
            width: 100% !important;
        }

        .rapor-signatures-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 2rem !important;
        }

        .rapor-signatures { break-inside: avoid; page-break-inside: avoid; }
        .rapor-signature-block { break-inside: avoid; page-break-inside: avoid; }
        .rapor-content-block { break-inside: avoid; page-break-inside: avoid; }
    }
</style>

<div class="rapor-outer relative min-h-screen bg-[#FFF8ED] px-3.5 py-6 sm:px-6 sm:py-8">

    <!-- DEKORASI BACKGROUND LEMBUT (DISEMBUNYIKAN SAAT PRINT) -->
    <div class="pointer-events-none fixed -left-20 top-20 -z-0 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl print:hidden"></div>
    <div class="pointer-events-none fixed -right-20 top-1/3 -z-0 h-80 w-80 rounded-full bg-orange-200/50 blur-3xl print:hidden"></div>

    <!-- BAR NAVIGASI & CETAK (DISEMBUNYIKAN SAAT PRINT) -->
    <div class="relative z-10 mx-auto mb-6 flex max-w-4xl flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between print:hidden">
        <a href="{{ url()->previous() ?: route('rapor.index') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-slate-700 shadow-sm ring-1 ring-orange-200 transition hover:bg-orange-50 sm:w-auto">
            ← Kembali
        </a>

        <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center sm:gap-3">
            @if($user->isAdmin() || $user->isGuru())
                <a href="{{ route('rapor.edit', $rapor->id_rapor) }}" class="inline-flex items-center justify-center rounded-full bg-blue-50 px-5 py-2.5 text-xs font-extrabold text-blue-700 ring-1 ring-blue-200 transition hover:bg-blue-100">
                    Edit Rapor Ini
                </a>
            @endif

            <button onclick="window.print()" class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-orange-500 px-6 py-2.5 text-xs font-extrabold text-white shadow-md shadow-orange-300 transition hover:bg-orange-600 active:scale-95">
                Cetak Rapor (Print / PDF)
            </button>
        </div>
    </div>

    <!-- NOTIFIKASI STATUS PUBLIKASI UNTUK GURU / KEPSEK -->
    @if(!$user->isWali() && $rapor->status_rapor !== 'diterbitkan')
        <div class="relative z-10 mx-auto mb-6 flex max-w-4xl flex-col items-start justify-between gap-3 rounded-3xl border-2 border-amber-300 bg-amber-50 p-4 text-xs text-amber-900 shadow-sm sm:flex-row sm:items-center sm:rounded-[2rem] sm:p-5 print:hidden">
            <div>
                <span class="text-sm font-black">Status Rapor: {{ strtoupper($rapor->status_rapor) }}</span>
                <p class="mt-0.5 text-amber-800">Rapor ini belum dipublikasikan oleh Kepala Sekolah, sehingga belum dapat dilihat oleh akun wali murid.</p>
            </div>
            @if($user->isAdmin())
                <a href="{{ route('rapor.edit', $rapor->id_rapor) }}" class="w-full shrink-0 rounded-full bg-emerald-600 px-5 py-2.5 text-center font-extrabold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto">
                    Setujui &amp; Publikasikan Sekarang
                </a>
            @endif
        </div>
    @endif

    <!-- LEMBAR RAPOR RESMI (RESPONSIF DI LAYAR, FORMAT A4 RESMI SAAT CETAK) -->
    <div class="rapor-paper relative z-10 mx-auto max-w-4xl overflow-hidden rounded-3xl bg-white p-4 shadow-xl ring-1 ring-orange-200/80 sm:rounded-[2.5rem] sm:p-10 md:p-14">
        <img src="{{ asset('images/logo-paud.png') }}" alt="" aria-hidden="true" class="rapor-watermark pointer-events-none">

        <!-- KOP SURAT YAYASAN -->
        <div class="border-b-4 border-double border-slate-900 pb-3 print:border-slate-900">
            <div class="flex items-center gap-2.5 sm:gap-5">
                <div class="shrink-0">
                    <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan Hidayatullah" class="rapor-kop-logo h-11 w-11 object-contain min-[420px]:h-14 min-[420px]:w-14 sm:h-20 sm:w-20">
                </div>

                <div class="min-w-0 flex-1 text-center text-slate-900">
                    <h1 class="rapor-kop-title text-xs font-black uppercase leading-tight tracking-wide min-[420px]:text-sm sm:text-xl">
                        YAYASAN HIDAYATULLAH HAQQUL YAQIN
                    </h1>
                    <p class="rapor-kop-sub mt-1 text-[8.5px] font-semibold leading-snug sm:text-xs">
                        SK. Menkumham RI No. : AHU-0015025.AH.01.04. Tahun 2024
                    </p>
                    <p class="rapor-kop-sub text-[8.5px] font-semibold leading-snug sm:text-xs">
                        Alamat : Jl. Cempaka, No. 15, Salakan, Mertoyudan, Kec. Mertoyudan, Kabupaten Magelang
                    </p>
                </div>

                <div class="shrink-0">
                    <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="rapor-kop-logo h-11 w-11 object-contain min-[420px]:h-14 min-[420px]:w-14 sm:h-20 sm:w-20">
                </div>
            </div>

            <div class="rapor-kop-sub mt-2 flex flex-wrap items-center justify-center gap-x-4 gap-y-0.5 text-center text-[8.5px] font-semibold text-slate-900 sm:text-[11px]">
                <span>Web: www.haqqulyaqin.or.id</span>
                <span>WhatsApp: 081328865303</span>
                <span>Email: humas@haqqulyaqin.or.id</span>
            </div>
        </div>

        <!-- JUDUL LAPORAN -->
        <div class="mt-6 text-center sm:mt-7">
            <h2 class="text-sm font-black uppercase tracking-wide text-slate-900 sm:text-lg">
                LAPORAN CAPAIAN PERKEMBANGAN ANAK
            </h2>
            <p class="mt-1 text-[11px] font-black uppercase text-blue-800 sm:text-xs">
                PERIODE: {{ strtoupper($rapor->periode->nama_periode) }} | TAHUN AJARAN {{ $rapor->periode->tahun_ajaran }}
            </p>
        </div>

        <!-- BIODATA ANAK -->
        <div class="mt-5 rounded-2xl border-2 border-orange-200 bg-white p-4 text-xs sm:mt-6 sm:p-5">
            <div class="rapor-biodata-grid grid grid-cols-1 gap-x-6 gap-y-2.5 sm:grid-cols-2">
                <div class="rapor-biodata-row flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-baseline">
                    <span class="rapor-biodata-label shrink-0 font-bold text-slate-500 min-[440px]:w-32">Nama Anak Didik:</span>
                    <span class="min-w-0 break-words text-sm font-black text-blue-950">{{ $rapor->anak->nama_anak }}</span>
                </div>
                <div class="rapor-biodata-row flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-baseline">
                    <span class="rapor-biodata-label shrink-0 font-bold text-slate-500 min-[440px]:w-32">Nomor Induk (NIS):</span>
                    <span class="font-mono font-black text-slate-800">{{ $rapor->anak->nis }}</span>
                </div>
                <div class="rapor-biodata-row flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-baseline">
                    <span class="rapor-biodata-label shrink-0 font-bold text-slate-500 min-[440px]:w-32">Kelompok Belajar:</span>
                    <span class="font-black text-orange-600">{{ $rapor->anak->kelompok }}</span>
                </div>
                <div class="rapor-biodata-row flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-baseline">
                    <span class="rapor-biodata-label shrink-0 font-bold text-slate-500 min-[440px]:w-32">Jenis Kelamin:</span>
                    <span class="font-bold text-slate-800">{{ $rapor->anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>

        <!-- A. LINGKUP PERKEMBANGAN -->
        <section class="mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">A. Lingkup Perkembangan</h2>
            <div class="space-y-4">
                @foreach($rapor->bagian as $bagian)
                    <article class="rapor-content-block border border-black p-3.5 sm:p-4">
                        <h3 class="break-words text-sm font-black text-slate-900">{{ $loop->iteration }}. {{ $bagian->judul_bagian }}</h3>
                        @if($bagian->isi_narasi)
                            <div class="mt-2 whitespace-pre-line break-words text-xs leading-6 text-slate-800">
                                @if($bagian->jenis_bagian === 'tabel')
                                    <div class="rapor-table-wrap overflow-x-auto">
                                        <table class="w-full min-w-[420px] border-collapse border border-black">
                                            <tbody>
                                                @foreach(preg_split('/\r?\n/', $bagian->isi_narasi) as $baris)
                                                    <tr>
                                                        @foreach(explode('|', $baris) as $sel)
                                                            <td class="border border-black p-2">{{ trim($sel) }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else{{ $bagian->isi_narasi }}@endif
                            </div>
                        @endif
                        @if($bagian->lokasi_file)
                            <figure class="mt-4 border-t border-black pt-3 text-center">
                                <img src="{{ asset('storage/' . $bagian->lokasi_file) }}" alt="Dokumentasi {{ $bagian->judul_bagian }}" class="mx-auto max-h-64 w-auto max-w-full object-contain">
                                @if($bagian->caption)<figcaption class="mt-2 text-center text-[11px] italic text-slate-500">{{ $bagian->caption }}</figcaption>@endif
                            </figure>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        <!-- B. PERKEMBANGAN AGAMA -->
        <section class="rapor-content-block mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">B. Perkembangan Agama</h2>
            <div class="rapor-table-wrap overflow-x-auto">
                <table class="w-full min-w-[400px] border-collapse border border-black text-xs">
                    <thead class="font-bold">
                        <tr class="bg-white">
                            <th class="w-10 border border-black p-2 text-left">No.</th>
                            <th class="border border-black p-2 text-left">Materi Penilaian</th>
                            <th class="w-28 border border-black p-2">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rapor->penilaian_agama ?? [] as $nilai)
                            <tr>
                                <td class="border border-black p-2">{{ $loop->iteration }}</td>
                                <td class="border border-black p-2">{{ $nilai['item'] ?? '-' }}</td>
                                <td class="border border-black p-2 text-center">{{ $nilai['nilai'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="border border-black p-3 text-center text-slate-500">Belum ada penilaian agama.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-[10px] leading-relaxed text-slate-700">Mumtaz (Istimewa): 90–100 · Jayyid Jiddan (Sangat Baik): 80–89 · Jayyid (Baik): 70–79 · Maqbul (Cukup): 60–69</p>
        </section>

        <!-- C. KARAKTER -->
        <section class="rapor-content-block mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">C. Karakter</h2>
            <div class="rapor-table-wrap overflow-x-auto">
                <table class="w-full min-w-[440px] border-collapse border border-black text-xs">
                    <thead class="font-bold">
                        <tr>
                            <th rowspan="2" class="w-10 border border-black p-2">No.</th>
                            <th rowspan="2" class="border border-black p-2 text-left">Bidang Perkembangan Karakter</th>
                            <th colspan="3" class="border border-black p-2">Capaian Perkembangan Anak</th>
                        </tr>
                        <tr>
                            <th class="w-12 border border-black p-2">MM</th>
                            <th class="w-12 border border-black p-2">C</th>
                            <th class="w-12 border border-black p-2">M</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rapor->karakter ?? [] as $item)
                            <tr>
                                <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border border-black p-2">{{ $item['item'] ?? '-' }}</td>
                                @foreach(['MM','C','M'] as $nilai)
                                    <td class="border border-black p-2 text-center font-bold">{{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-[10px]">MM: Mulai Muncul · C: Cakap · M: Mahir</p>
        </section>

        <!-- D. TUMBUH KEMBANG ANAK -->
        <section class="rapor-content-block mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">D. Tumbuh Kembang Anak</h2>
            <div class="rapor-table-wrap overflow-x-auto">
                <table class="w-full min-w-[440px] border-collapse border border-black text-xs">
                    <thead class="font-bold">
                        <tr>
                            <th rowspan="2" class="w-10 border border-black p-2">No.</th>
                            <th rowspan="2" class="border border-black p-2 text-left">Keadaan<br>Tumbuh Kembang</th>
                            <th colspan="3" class="border border-black p-2">Penilaian</th>
                        </tr>
                        <tr>
                            <th class="w-16 border border-black p-2">Baik</th>
                            <th class="w-16 border border-black p-2">Cukup</th>
                            <th class="w-16 border border-black p-2">Kurang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rapor->tumbuh_kembang ?? [] as $item)
                            <tr>
                                <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                                <td class="border border-black p-2">{{ $item['item'] ?? '-' }}</td>
                                @foreach(['Baik','Cukup','Kurang'] as $nilai)
                                    <td class="border border-black p-2 text-center font-bold">{{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-[10px]">Keterangan: Baik · Cukup · Kurang</p>
        </section>

        <!-- E. REFLEKSI GURU -->
        <section class="mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">E. Refleksi Guru</h2>
            <div class="min-h-32 whitespace-pre-line break-words border border-black p-3.5 text-xs leading-6 sm:p-4">{{ $rapor->refleksi_guru ?: ' ' }}</div>
        </section>

        <!-- F. REFLEKSI ORANG TUA -->
        <section class="mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">F. Refleksi Orang Tua</h2>
            <div class="min-h-[220px] whitespace-pre-line break-words border border-black p-3.5 text-xs leading-6 sm:min-h-[300px] sm:p-4">{{ $rapor->refleksi_orang_tua ?: ' ' }}</div>
        </section>

        <!-- G. KETIDAKHADIRAN -->
        <section class="mt-7 sm:mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">G. Ketidakhadiran</h2>
            <table class="w-full border-collapse border border-black text-xs">
                <tbody>
                    @foreach(['sakit' => 'Sakit', 'izin' => 'Izin', 'tanpa_keterangan' => 'Tanpa Keterangan'] as $key => $label)
                        <tr>
                            <td class="border border-black p-2">{{ $label }}</td>
                            <td class="w-24 border border-black p-2 text-center sm:w-28">{{ $rapor->kehadiran[$key] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <!-- TANGGAL DAN TANDA TANGAN -->
        @php
            $isKb = str_contains(strtoupper($rapor->anak->kelompok ?? ''), 'KB');
            $namaGuru = $isKb ? 'Miss Tata' : 'Miss Dewi';
            $penyetuju = $rapor->penyetuju;
            $tanggalTerbit = $rapor->diterbitkan_pada ?: $rapor->tanggal_rapor ?: now();
        @endphp
        <div class="rapor-signatures mt-12 border-t border-transparent pt-4 text-xs sm:mt-14">
            <div class="mb-6 text-right font-semibold text-slate-800">
                Magelang, {{ \Carbon\Carbon::parse($tanggalTerbit)->translatedFormat('j F Y') }}
            </div>

            <div class="rapor-signatures-grid grid grid-cols-1 gap-8 text-center sm:grid-cols-2">
                <!-- TANDA TANGAN ORANG TUA -->
                <div class="rapor-signature-block">
                    <p class="font-semibold text-slate-800">Orang Tua/Wali Murid</p>
                    <div class="mx-auto h-20 w-full max-w-[180px]"></div>
                    <p class="font-semibold text-slate-800">(................................)</p>
                </div>

                <!-- TANDA TANGAN GURU -->
                <div class="rapor-signature-block">
                    <p class="font-semibold text-slate-800">Guru Pendamping Kelas,</p>
                    <div class="mx-auto flex h-20 w-full max-w-[180px] items-center justify-center">
                        @if($isKb)
                            <img src="{{ asset('images/ttd-miss-tata.png') }}" alt="Tanda tangan Miss Tata" class="h-20 w-full max-w-[180px] object-contain object-center">
                        @else
                            <img src="{{ asset('images/ttd-miss-dewi.jpg') }}" alt="Tanda tangan Miss Dewi" class="h-20 w-full max-w-[180px] scale-[0.9] object-contain object-center">
                        @endif
                    </div>
                    <p class="text-sm font-black text-blue-950 underline">{{ $namaGuru }}</p>
                    <p class="mt-0.5 text-[10px] font-semibold text-slate-500">Pendidik PAUD Haqqul Yaqin</p>
                </div>
            </div>

            <!-- TANDA TANGAN KEPALA SEKOLAH -->
            <div class="rapor-signature-block mx-auto mt-10 max-w-xs text-center">
                <p class="font-semibold text-slate-800">
                    Mengetahui,<br>
                    Kepala Sekolah PAUD Haqqul Yaqin
                </p>
                <div class="mx-auto flex h-20 w-full max-w-[180px] items-center justify-center">
                    @if($rapor->status_rapor === 'diterbitkan' && $rapor->disetujui_oleh)
                        <img src="{{ asset($penyetuju?->tanda_tangan_path ?: 'images/ttd-bu-nurva.jpeg') }}" alt="Tanda tangan kepala sekolah" class="h-20 w-full max-w-[180px] scale-110 object-contain object-center">
                    @else
                        <span class="text-[11px] italic text-slate-300">[ Belum Disahkan ]</span>
                    @endif
                </div>
                <p class="break-words text-sm font-black text-blue-950 underline">{{ $penyetuju->nama_lengkap ?? 'Nurva Aghniatri Fadhila, S.Pd.' }}</p>
                <p class="mt-0.5 text-[10px] font-semibold text-slate-500">Kepala Sekolah PAUD Haqqul Yaqin</p>
            </div>
        </div>

    </div>

</div>
@endsection
