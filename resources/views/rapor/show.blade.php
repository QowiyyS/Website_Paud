@extends('layouts.app')

@section('title', 'Laporan Perkembangan Anak | ' . $rapor->anak->nama_anak)

@section('content')
<style>
    .rapor-watermark { display: none; }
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
        .rapor-signatures { break-inside: avoid; page-break-inside: avoid; }
        .rapor-signature-block { break-inside: avoid; page-break-inside: avoid; }
         .rapor-content-block { break-inside: avoid; page-break-inside: avoid; }
    }
</style>
<div class="relative min-h-screen bg-[#FFF8ED] py-8 px-4 sm:px-6">

    <!-- DEKORASI BACKGROUND LEMBUT (DISEMBUNYIKAN SAAT PRINT) -->
    <div class="pointer-events-none fixed -left-20 top-20 -z-0 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl print:hidden"></div>
    <div class="pointer-events-none fixed -right-20 top-1/3 -z-0 h-80 w-80 rounded-full bg-orange-200/50 blur-3xl print:hidden"></div>

    <!-- BAR NAVIGASI & CETAK (DISEMBUNYIKAN SAAT PRINT) -->
    <div class="relative z-10 mx-auto max-w-4xl mb-6 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ url()->previous() ?: route('rapor.index') }}" class="rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-slate-700 shadow-sm ring-1 ring-orange-200 hover:bg-orange-50 transition">
            Kembali
        </a>

        <div class="flex items-center gap-3">
            @if($user->isAdmin() || $user->isGuru())
            <a href="{{ route('rapor.edit', $rapor->id_rapor) }}" class="rounded-full bg-blue-50 px-5 py-2.5 text-xs font-extrabold text-blue-700 ring-1 ring-blue-200 hover:bg-blue-100 transition">
                Edit Rapor Ini
            </a>
            @endif

            <button onclick="window.print()" class="rounded-full bg-orange-500 px-6 py-2.5 text-xs font-extrabold text-white shadow-md shadow-orange-300 hover:bg-orange-600 active:scale-95 transition cursor-pointer flex items-center gap-2">
                Cetak Rapor (Print / PDF)
            </button>
        </div>
    </div>

    <!-- NOTIFIKASI STATUS PUBLIKASI UNTUK GURU / KEPSEK -->
    @if(!$user->isWali() && $rapor->status_rapor !== 'diterbitkan')
    <div class="relative z-10 mx-auto max-w-4xl mb-6 rounded-[2rem] bg-amber-50 p-5 border-2 border-amber-300 text-xs text-amber-900 print:hidden flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm">
        <div>
            <span class="font-black text-sm">Status Rapor: {{ strtoupper($rapor->status_rapor) }}</span>
            <p class="mt-0.5 text-amber-800">Rapor ini belum dipublikasikan oleh Kepala Sekolah, sehingga belum dapat dilihat oleh akun wali murid.</p>
        </div>
        @if($user->isAdmin())
        <a href="{{ route('rapor.edit', $rapor->id_rapor) }}" class="shrink-0 rounded-full bg-emerald-600 px-5 py-2 font-extrabold text-white shadow-sm hover:bg-emerald-700 transition">
            Setujui & Publikasikan Sekarang
        </a>
        @endif
    </div>
    @endif

    <!-- LEMBAR RAPOR RESMI (A4 STYLE) -->
    <div class="rapor-paper relative z-10 mx-auto max-w-4xl overflow-hidden bg-white p-8 sm:p-14 shadow-xl rounded-[2.5rem] ring-1 ring-orange-200/80 print:shadow-none print:border-none print:ring-0 print:p-0 print:rounded-none">
        <img src="{{ asset('images/logo-paud.png') }}" alt="" aria-hidden="true" class="rapor-watermark pointer-events-none">

        <!-- KOP SURAT YAYASAN -->
        <div class="border-b-4 border-double border-slate-900 pb-2 print:border-slate-900">
            <div class="flex items-center gap-3 sm:gap-5">
                <div class="w-16 shrink-0 sm:w-20">
                    <img src="{{ asset('images/logo-yayasan.png') }}" alt="Logo Yayasan Hidayatullah" class="h-16 w-16 object-contain sm:h-20 sm:w-20">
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
                    <img src="{{ asset('images/logo-paud.png') }}" alt="Logo PAUD Haqqul Yaqin" class="h-16 w-16 object-contain sm:h-20 sm:w-20">
                </div>
            </div>
            <p class="mt-2 text-center text-[8px] font-semibold text-slate-900 sm:text-[11px]">
                Web: www.haqqul yaqin.or.id&nbsp;&nbsp; WhatsApp : 081328865303&nbsp;&nbsp; Email : humas@haqqulyaqin.or.id
            </p>
        </div>

        <!-- JUDUL LAPORAN -->
        <div class="text-center mt-7">
            <h2 class="text-base sm:text-lg font-black text-slate-900 uppercase tracking-wide">
                LAPORAN CAPAIAN PERKEMBANGAN ANAK
            </h2>
            <p class="text-xs font-black text-blue-800 uppercase mt-1">
                PERIODE: {{ strtoupper($rapor->periode->nama_periode) }} | TAHUN AJARAN {{ $rapor->periode->tahun_ajaran }}
            </p>
        </div>

        <!-- BIODATA ANAK -->
        <div class="mt-6 rounded-2xl bg-white p-5 border-2 border-orange-200 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-6">
                <div class="flex items-center">
                    <span class="w-32 text-slate-500 font-bold">Nama Anak Didik:</span>
                    <span class="font-black text-blue-950 text-sm">{{ $rapor->anak->nama_anak }}</span>
                </div>
                <div class="flex items-center">
                    <span class="w-32 text-slate-500 font-bold">Nomor Induk (NIS):</span>
                    <span class="font-mono font-black text-slate-800">{{ $rapor->anak->nis }}</span>
                </div>
                <div class="flex items-center">
                    <span class="w-32 text-slate-500 font-bold">Kelompok Belajar:</span>
                    <span class="font-black text-orange-600">{{ $rapor->anak->kelompok }}</span>
                </div>
                <div class="flex items-center">
                    <span class="w-32 text-slate-500 font-bold">Jenis Kelamin:</span>
                    <span class="font-bold text-slate-800">{{ $rapor->anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>

        <!-- A. LINGKUP PERKEMBANGAN -->
        <section class="mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">A. Lingkup Perkembangan</h2>
            <div class="space-y-4">
                @foreach($rapor->bagian as $bagian)
                    <article class="rapor-content-block border border-black p-4">
                        <h3 class="text-sm font-black text-slate-900">{{ $loop->iteration }}. {{ $bagian->judul_bagian }}</h3>
                        @if($bagian->isi_narasi)<div class="mt-2 whitespace-pre-line text-xs leading-6 text-slate-800">@if($bagian->jenis_bagian === 'tabel')<table class="w-full border-collapse border border-black"><tbody>@foreach(preg_split('/\r?\n/', $bagian->isi_narasi) as $baris)<tr>@foreach(explode('|', $baris) as $sel)<td class="border border-black p-2">{{ trim($sel) }}</td>@endforeach</tr>@endforeach</tbody></table>@else{{ $bagian->isi_narasi }}@endif</div>@endif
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
        <section class="mt-8 rapor-content-block">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">B. Perkembangan Agama</h2>
            <table class="w-full border-collapse border border-black text-xs">
                <thead class="font-bold"><tr class="bg-white"><th class="border border-black p-2 text-left">No.</th><th class="border border-black p-2 text-left">Materi Penilaian</th><th class="border border-black p-2">Nilai</th></tr></thead>
                <tbody>
                    @forelse($rapor->penilaian_agama ?? [] as $nilai)
                        <tr><td class="border border-black p-2">{{ $loop->iteration }}</td><td class="border border-black p-2">{{ $nilai['item'] ?? '-' }}</td><td class="border border-black p-2 text-center">{{ $nilai['nilai'] ?? '-' }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="border border-black p-3 text-center text-slate-500">Belum ada penilaian agama.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="mt-2 text-[10px] text-slate-700">Mumtaz (Istimewa): 90–100 · Jayyid Jiddan (Sangat Baik): 80–89 · Jayyid (Baik): 70–79 · Maqbul (Cukup): 60–69</p>
        </section>

        <section class="mt-8"><h2 class="mb-3 text-sm font-black uppercase text-slate-900">C. Karakter</h2><table class="w-full border-collapse border border-black text-xs"><thead class="font-bold"><tr><th rowspan="2" class="border border-black p-2">No.</th><th rowspan="2" class="border border-black p-2 text-left">Bidang Perkembangan Karakter</th><th colspan="3" class="border border-black p-2">Capaian Perkembangan Anak</th></tr><tr><th class="border border-black p-2">MM</th><th class="border border-black p-2">C</th><th class="border border-black p-2">M</th></tr></thead><tbody>@foreach($rapor->karakter ?? [] as $item)<tr><td class="border border-black p-2 text-center">{{ $loop->iteration }}</td><td class="border border-black p-2">{{ $item['item'] ?? '-' }}</td>@foreach(['MM','C','M'] as $nilai)<td class="border border-black p-2 text-center">{{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}</td>@endforeach</tr>@endforeach</tbody></table><p class="mt-2 text-[10px]">MM: Mulai Muncul · C: Cakap · M: Mahir</p></section>
        <section class="mt-8"><h2 class="mb-3 text-sm font-black uppercase text-slate-900">D. Tumbuh Kembang Anak</h2><table class="w-full border-collapse border border-black text-xs"><thead class="font-bold"><tr><th rowspan="2" class="border border-black p-2">No.</th><th rowspan="2" class="border border-black p-2 text-left">Keadaan<br>Tumbuh Kembang</th><th colspan="3" class="border border-black p-2">Penilaian</th></tr><tr><th class="border border-black p-2">Baik</th><th class="border border-black p-2">Cukup</th><th class="border border-black p-2">Kurang</th></tr></thead><tbody>@foreach($rapor->tumbuh_kembang ?? [] as $item)<tr><td class="border border-black p-2 text-center">{{ $loop->iteration }}</td><td class="border border-black p-2">{{ $item['item'] ?? '-' }}</td>@foreach(['Baik','Cukup','Kurang'] as $nilai)<td class="border border-black p-2 text-center">{{ ($item['nilai'] ?? '') === $nilai ? '✓' : '' }}</td>@endforeach</tr>@endforeach</tbody></table><p class="mt-2 text-[10px]">Keterangan: Baik · Cukup · Kurang</p></section>        <section class="mt-8"><h2 class="mb-3 text-sm font-black uppercase text-slate-900">E. Refleksi Guru</h2><div class="min-h-32 border border-black p-4 text-xs leading-6 whitespace-pre-line">{{ $rapor->refleksi_guru ?: ' ' }}</div></section>
        <section class="mt-8"><h2 class="mb-3 text-sm font-black uppercase text-slate-900">F. Refleksi Orang Tua</h2><div style="min-height: 300px" class="border border-black p-4 text-xs leading-6 whitespace-pre-line">{{ $rapor->refleksi_orang_tua ?: ' ' }}</div></section>
        <section class="mt-8">
            <h2 class="mb-3 text-sm font-black uppercase text-slate-900">G. Ketidakhadiran</h2>
            <table class="w-full border-collapse border border-black text-xs"><tbody>
                @foreach(['sakit' => 'Sakit', 'izin' => 'Izin', 'tanpa_keterangan' => 'Tanpa Keterangan'] as $key => $label)
                    <tr><td class="border border-black p-2">{{ $label }}</td><td class="w-28 border border-black p-2 text-center">{{ $rapor->kehadiran[$key] ?? 0 }}</td></tr>
                @endforeach
            </tbody></table>
        </section>
        <!-- TANGGAL DAN TANDA TANGAN -->
        @php
            $isKb = str_contains(strtoupper($rapor->anak->kelompok ?? ''), 'KB');
            $namaGuru = $isKb ? 'Miss Tata' : 'Miss Dewi';
            $penyetuju = $rapor->penyetuju;
            $tanggalTerbit = $rapor->diterbitkan_pada ?: $rapor->tanggal_rapor ?: now();
        @endphp
        <div class="rapor-signatures mt-14 border-t border-transparent pt-4 text-xs">
            <div class="mb-6 text-right font-semibold text-slate-800">
                Magelang, {{ \Carbon\Carbon::parse($tanggalTerbit)->translatedFormat('j F Y') }}
            </div>

            <div class="grid grid-cols-2 gap-8 text-center">
                <!-- TANDA TANGAN ORANG TUA -->
                <div>
                    <p class="font-semibold text-slate-800">Orang Tua/Wali Murid</p>
                    <div class="mx-auto h-20 w-[180px]"></div>
                    <p class="font-semibold text-slate-800">(................................)</p>
                </div>

                <!-- TANDA TANGAN GURU -->
                <div>
                    <p class="font-semibold text-slate-800">Guru Pendamping Kelas,</p>
                    <div class="mx-auto flex h-20 w-[180px] items-center justify-center">
                        @if($isKb)
                            <img src="{{ asset('images/ttd-miss-tata.png') }}" alt="Tanda tangan Miss Tata" class="h-20 w-[180px] object-contain object-center">
                        @else
                            <img src="{{ asset('images/ttd-miss-dewi.jpg') }}" alt="Tanda tangan Miss Dewi" class="h-20 w-[180px] scale-[0.9] object-contain object-center">
                        @endif
                    </div>
                    <p class="font-black text-blue-950 underline text-sm">{{ $namaGuru }}</p>
                    <p class="mt-0.5 text-[10px] font-semibold text-slate-500">Pendidik PAUD Haqqul Yaqin</p>
                </div>
            </div>

            <!-- TANDA TANGAN KEPALA SEKOLAH -->
            <div class="mx-auto mt-10 max-w-xs text-center">
                <p class="font-semibold text-slate-800">
                    Mengetahui,<br>
                    Kepala Sekolah PAUD Haqqul Yaqin
                </p>
                <div class="mx-auto flex h-20 w-[180px] items-center justify-center">
                    @if($rapor->status_rapor === 'diterbitkan' && $rapor->disetujui_oleh)
                        <img src="{{ asset($penyetuju?->tanda_tangan_path ?: 'images/ttd-bu-nurva.jpeg') }}" alt="Tanda tangan kepala sekolah" class="h-20 w-[180px] scale-110 object-contain object-center">
                    @else
                        <span class="text-[11px] italic text-slate-300">[ Belum Disahkan ]</span>
                    @endif
                </div>
                <p class="font-black text-blue-950 underline text-sm">{{ $penyetuju->nama_lengkap ?? 'Nurva Aghniatri Fadhila, S.Pd.' }}</p>
                <p class="mt-0.5 text-[10px] font-semibold text-slate-500">Kepala Sekolah PAUD Haqqul Yaqin</p>
            </div>
        </div>

    </div>

</div>
@endsection