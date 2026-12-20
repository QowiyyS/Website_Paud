@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil | KB-TK Haquul Yaqin')

@section('content')
<div class="min-h-screen bg-[#FFF8ED] px-4 py-8 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-2xl">

        <!-- KARTU SUKSES -->
        <div class="overflow-hidden rounded-3xl border-2 border-orange-200 bg-white shadow-xl">


            <!-- HEADER SUKSES -->
            <div style="background-color: #245477; color: #FFFFFF; padding: 24px 24px 26px;"
                class="text-center sm:px-8">

                <!-- IKON SUKSES -->
                <div class="mx-auto mb-3 mt-1 flex h-14 w-14 items-center justify-center rounded-full bg-[#FF8A24] text-3xl font-bold text-white shadow-md ring-4 ring-white/30">
                    ✓
                </div>

                <!-- LABEL -->
                <span style="color: #FFFFFF; background-color: rgba(255,255,255,0.18);"
                    class="inline-flex rounded-full border border-white/40 px-3 py-1 text-[11px] font-bold uppercase tracking-wider">
                    Formulir Berhasil Terkirim
                </span>

                <!-- JUDUL -->
                <h1 style="color: #FFFFFF;"
                    class="mt-2 text-xl font-black leading-tight sm:text-2xl">
                    Alhamdulillah, Pendaftaran Berhasil!
                </h1>

                <!-- DESKRIPSI -->
                <p style="color: #FFFFFF;"
                    class="mx-auto mt-2 max-w-lg text-xs leading-relaxed sm:text-sm">
                    Data calon peserta didik baru telah tersimpan di sistem KB-TK Haquul Yaqin. Simpan Nomor Registrasi Anda di bawah ini.
                </p>

            </div>

            <div class="space-y-5 p-5 sm:p-7">

                <!-- KOTAK NOMOR REGISTRASI -->
                <div class="rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/70 p-4 text-center">

                    <p class="text-[11px] font-bold uppercase tracking-widest text-orange-600">
                        Nomor Registrasi Pendaftaran
                    </p>

                    <p class="mt-1 break-words font-mono text-2xl font-black tracking-wider text-blue-950 sm:text-3xl">
                        {{ $pendaftaran->nomor_registrasi }}
                    </p>

                    <p class="mt-2 text-[11px] text-slate-600">
                        Waktu: {{ $pendaftaran->created_at->translatedFormat('d F Y, H:i') }} WIB
                        • Program:
                        <strong class="text-blue-950">
                            {{ $pendaftaran->program === 'KB' ? 'Kelompok Bermain (KB)' : 'Taman Kanak-Kanak (TK)' }}
                        </strong>
                    </p>

                </div>


                <!-- RINGKASAN DATA PENDAFTAR -->
                <div class="rounded-2xl border border-orange-100 bg-slate-50/70 p-4 text-xs">

                    <h3 class="mb-2.5 border-b border-slate-200 pb-2 font-extrabold text-blue-950">
                        Ringkasan Data Calon Siswa
                    </h3>

                    <dl class="space-y-2.5 text-slate-700">

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Nama Lengkap
                            </dt>
                            <dd class="min-[440px]:text-right font-bold text-blue-950 break-words">
                                {{ $pendaftaran->nama_lengkap }} ({{ $pendaftaran->nama_panggilan ?: '-' }})
                            </dd>
                        </div>

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Jenis Kelamin / Usia
                            </dt>
                            <dd class="min-[440px]:text-right font-semibold text-slate-700">
                                {{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                • {{ $pendaftaran->usia ?: '-' }}
                            </dd>
                        </div>

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Tempat, Tgl Lahir
                            </dt>
                            <dd class="min-[440px]:text-right font-semibold text-slate-700">
                                {{ $pendaftaran->tempat_lahir }},
                                {{ $pendaftaran->tanggal_lahir ? $pendaftaran->tanggal_lahir->translatedFormat('d F Y') : '-' }}
                            </dd>
                        </div>

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Orang Tua (Ayah / Ibu)
                            </dt>
                            <dd class="min-[440px]:text-right font-semibold text-slate-700 break-words">
                                {{ $pendaftaran->nama_ayah ?: '-' }} / {{ $pendaftaran->nama_ibu ?: '-' }}
                            </dd>
                        </div>

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Kontak WhatsApp
                            </dt>
                            <dd class="min-[440px]:text-right font-semibold text-blue-700">
                                +{{ $pendaftaran->kontak_utama }}
                            </dd>
                        </div>

                        <div class="flex flex-col gap-0.5 min-[440px]:flex-row min-[440px]:items-start min-[440px]:justify-between min-[440px]:gap-3">
                            <dt class="shrink-0 font-medium text-slate-500">
                                Alamat
                            </dt>
                            <dd class="min-[440px]:max-w-xs break-words min-[440px]:text-right font-semibold text-slate-700">
                                {{ $pendaftaran->alamat }}
                            </dd>
                        </div>

                    </dl>

                </div>


                <!-- LANGKAH SELANJUTNYA: KONFIRMASI WA -->
                <div class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 text-center sm:text-left">

                    <h4 class="flex items-center justify-center gap-1.5 text-center text-xs font-black text-blue-950 sm:text-sm">
                        <span>📲</span>
                        Konfirmasi Pendaftaran ke Panitia PPDB
                    </h4>

                    <p class="mt-2 text-center text-xs leading-relaxed text-blue-800">
                        Klik tombol di bawah ini untuk mengirimkan konfirmasi pendaftaran secara langsung ke WhatsApp Admin KB-TK Haquul Yaqin agar berkas pendaftaran segera diverifikasi.
                    </p>

                    <a href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-xs font-black text-white shadow-md transition duration-300 hover:shadow-lg sm:text-sm" style="background-color: #25D366;" onmouseover="this.style.backgroundColor='#128C7E'" onmouseout="this.style.backgroundColor='#25D366'">

                        <span>💬 Konfirmasi via WhatsApp Sekarang</span>

                    </a>

                </div>


                <!-- TOMBOL NAVIGASI & CETAK -->
                <div class="flex flex-col gap-3 border-t border-orange-100 pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <!-- TOMBOL CETAK -->
                    <button onclick="window.print()"
                        type="button"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-orange-300 bg-white px-4 py-2.5 text-xs font-bold text-orange-700 transition hover:bg-orange-50 cursor-pointer">

                        <span>🖨 Cetak Bukti Pendaftaran</span>

                    </button>

                    <!-- KEMBALI KE HALAMAN UTAMA -->
                    <a href="{{ route('landing') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-950 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-blue-900">

                        <span>← Kembali ke Halaman Utama</span>

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection