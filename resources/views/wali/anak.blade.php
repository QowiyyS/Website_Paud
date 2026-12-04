@extends('layouts.app')

@section('title', 'Data Ananda | PAUD Haqqul Yaqin')

@section('content')
<div class="min-h-screen bg-[#FFF8ED] px-4 py-8 sm:px-6">

    <main class="mx-auto max-w-4xl">

        <!-- KEMBALI KE PORTAL WALI -->
        <a href="{{ route('wali.dashboard') }}"
            class="text-sm font-bold text-blue-700 transition hover:text-orange-600">
            ← Kembali ke portal wali
        </a>


        <!-- HEADER DATA ANANDA -->
        <header style="background-color: #245477; color: #FFFFFF;"
            class="mt-4 rounded-3xl p-6 shadow-lg sm:p-8">

            <p style="color: #FFD19B;"
                class="text-xs font-bold uppercase tracking-widest">
                PORTAL WALI MURID
            </p>

            <h1 style="color: #FFFFFF;"
                class="mt-2 text-2xl font-black sm:text-3xl">
                {{ $anak->nama_anak }}
            </h1>

            <p style="color: #FFFFFF;"
                class="mt-1 text-sm">
                NIS {{ $anak->nis }} · Kelompok {{ $anak->kelompok }}
            </p>

            <p style="color: #FFFFFF;"
                class="mt-3 max-w-lg text-xs leading-relaxed sm:text-sm">
                Selamat datang di halaman informasi ananda. Orang tua dapat melihat dan memperbarui data diri serta memantau perkembangan belajar ananda melalui rapor.
            </p>

        </header>


        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
        <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm font-semibold text-blue-800">
            {{ session('success') }}
        </div>
        @endif

        <!-- NOTIFIKASI ERROR -->
        @if($errors->any())
        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            Periksa kembali isian data ananda.
        </div>
        @endif


        <!-- NAVIGASI INFORMASI ANANDA -->
        <section class="mt-7">

            <div class="mb-4">
                <h2 class="text-lg font-black text-blue-950 sm:text-xl">
                    Jelajahi Informasi Ananda
                </h2>

                <p class="mt-1 text-sm text-slate-600">
                    Pilih bagian yang ingin Anda lihat.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">

                <!-- KARTU DATA DIRI -->
                <a href="#data-diri"
                    class="group rounded-2xl border border-orange-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-orange-400 hover:shadow-md">

                    <div class="flex items-start justify-between">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-2xl">
                            👤
                        </div>

                        <span class="rounded-full bg-orange-50 px-3 py-1 text-[10px] font-bold text-orange-700">
                            Dapat diperbarui
                        </span>

                    </div>

                    <h3 class="mt-4 font-black text-blue-950">
                        Data Diri Ananda
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Lihat dan perbarui informasi identitas, kesehatan, serta data orang tua atau wali.
                    </p>

                    <div class="mt-4 flex items-center gap-1 text-xs font-bold text-orange-600 transition group-hover:gap-2">
                        Lihat Data Diri
                        <span>→</span>
                    </div>

                </a>


                <!-- KARTU RAPOR -->
                <a href="#rapor"
                    class="group rounded-2xl border border-blue-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-blue-400 hover:shadow-md">

                    <div class="flex items-start justify-between">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                            📚
                        </div>

                        <span class="rounded-full bg-blue-50 px-3 py-1 text-[10px] font-bold text-blue-700">
                            Informasi akademik
                        </span>

                    </div>

                    <h3 class="mt-4 font-black text-blue-950">
                        Rapor Ananda
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-slate-600">
                        Lihat hasil perkembangan dan pembelajaran ananda berdasarkan rapor yang diterbitkan sekolah.
                    </p>

                    <div class="mt-4 flex items-center gap-1 text-xs font-bold text-blue-700 transition group-hover:gap-2">
                        Lihat Rapor
                        <span>→</span>
                    </div>

                </a>

            </div>

        </section>


        <!-- BAGIAN DATA DIRI -->
        <section id="data-diri"
            class="mt-8 scroll-mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-orange-200 sm:p-8">

            <!-- JUDUL DATA DIRI -->
            <div class="mb-6 border-b border-orange-100 pb-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-xl">
                        👤
                    </div>

                    <div>
                        <h2 class="text-xl font-black text-blue-950">
                            Informasi Data Diri Ananda
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Orang tua dapat memperbarui informasi apabila terdapat perubahan.
                        </p>
                    </div>

                </div>

            </div>


            <!-- FORM DATA DIRI -->
            <form action="{{ route('wali.anak.update', $anak->id_anak) }}"
                method="POST"
                class="grid gap-4 sm:grid-cols-2">

                @csrf
                @method('PUT')


                <!-- IDENTITAS ANAK -->
                <div class="sm:col-span-2">
                    <h3 class="mb-1 text-sm font-extrabold text-blue-900">
                        Identitas Anak
                    </h3>
                    <p class="text-xs text-slate-500">
                        Informasi dasar mengenai ananda.
                    </p>
                </div>

                <label class="text-sm font-bold text-slate-700">
                    Nama lengkap
                    <input name="nama_anak"
                        required
                        value="{{ old('nama_anak', $anak->nama_anak) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    NIS
                    <input disabled
                        value="{{ $anak->nis }}"
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 font-normal text-slate-500">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Nama panggilan
                    <input name="nama_panggilan"
                        value="{{ old('nama_panggilan', $anak->nama_panggilan) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Jenis kelamin
                    <select name="jenis_kelamin"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                        <option value="L" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'L')>
                            Laki-laki
                        </option>

                        <option value="P" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'P')>
                            Perempuan
                        </option>

                    </select>
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Tempat lahir
                    <input name="tempat_lahir"
                        value="{{ old('tempat_lahir', $anak->tempat_lahir) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Tanggal lahir
                    <input type="date"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $anak->tanggal_lahir) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Usia
                    <input name="usia"
                        value="{{ old('usia', $anak->usia) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Alamat
                    <textarea name="alamat"
                        rows="2"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">{{ old('alamat', $anak->alamat) }}</textarea>
                </label>


                <!-- INFORMASI FISIK DAN KEBIASAAN -->
                <div class="mt-3 border-t border-orange-100 pt-5 sm:col-span-2">
                    <h3 class="text-sm font-extrabold text-blue-900">
                        Informasi Fisik dan Kebiasaan
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi tambahan untuk mendukung perhatian dan pendampingan ananda di sekolah.
                    </p>
                </div>

                <label class="text-sm font-bold text-slate-700">
                    Berat badan
                    <input name="berat_badan"
                        value="{{ old('berat_badan', $anak->berat_badan) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Tinggi badan
                    <input name="tinggi_badan"
                        value="{{ old('tinggi_badan', $anak->tinggi_badan) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Lingkar kepala
                    <input name="lingkar_kepala"
                        value="{{ old('lingkar_kepala', $anak->lingkar_kepala) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Anak ke-
                    <input type="number"
                        name="anak_ke"
                        value="{{ old('anak_ke', $anak->anak_ke) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Jumlah saudara
                    <input type="number"
                        name="jumlah_saudara"
                        value="{{ old('jumlah_saudara', $anak->jumlah_saudara) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Cita-cita
                    <input name="cita_cita"
                        value="{{ old('cita_cita', $anak->cita_cita) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Hobi
                    <input name="hobby"
                        value="{{ old('hobby', $anak->hobby) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700 sm:col-span-2">
                    Riwayat penyakit
                    <textarea name="riwayat_penyakit"
                        rows="2"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">{{ old('riwayat_penyakit', $anak->riwayat_penyakit) }}</textarea>
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Makanan yang dihindari
                    <input name="makanan_dihindari"
                        value="{{ old('makanan_dihindari', $anak->makanan_dihindari) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Minuman yang dihindari
                    <input name="minuman_dihindari"
                        value="{{ old('minuman_dihindari', $anak->minuman_dihindari) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>


                <!-- DATA ORANG TUA / WALI -->
                <div class="mt-3 border-t border-orange-100 pt-5 sm:col-span-2">
                    <h3 class="text-sm font-extrabold text-blue-900">
                        Data Orang Tua / Wali
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi orang tua atau wali dari ananda.
                    </p>
                </div>

                @foreach(['ayah' => 'Ayah', 'ibu' => 'Ibu'] as $waliKey => $waliLabel)

                <label class="text-sm font-bold text-slate-700">
                    Nama {{ strtolower($waliLabel) }}
                    <input name="nama_{{ $waliKey }}"
                        value="{{ old('nama_'.$waliKey, $anak->{'nama_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Tempat/tanggal lahir {{ strtolower($waliLabel) }}
                    <input name="ttl_{{ $waliKey }}"
                        value="{{ old('ttl_'.$waliKey, $anak->{'ttl_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Pekerjaan {{ strtolower($waliLabel) }}
                    <input name="pekerjaan_{{ $waliKey }}"
                        value="{{ old('pekerjaan_'.$waliKey, $anak->{'pekerjaan_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Pendidikan {{ strtolower($waliLabel) }}
                    <input name="pendidikan_{{ $waliKey }}"
                        value="{{ old('pendidikan_'.$waliKey, $anak->{'pendidikan_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Pendapatan {{ strtolower($waliLabel) }}
                    <input name="pendapatan_{{ $waliKey }}"
                        value="{{ old('pendapatan_'.$waliKey, $anak->{'pendapatan_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Usia {{ strtolower($waliLabel) }}
                    <input name="usia_{{ $waliKey }}"
                        value="{{ old('usia_'.$waliKey, $anak->{'usia_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    No. telepon/WhatsApp {{ strtolower($waliLabel) }}
                    <input name="no_hp_{{ $waliKey }}"
                        value="{{ old('no_hp_'.$waliKey, $anak->{'no_hp_'.$waliKey}) }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">
                </label>

                <label class="text-sm font-bold text-slate-700">
                    Alamat {{ strtolower($waliLabel) }}
                    <textarea name="alamat_{{ $waliKey }}"
                        rows="2"
                        class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2 font-normal">{{ old('alamat_'.$waliKey, $anak->{'alamat_'.$waliKey}) }}</textarea>
                </label>

                @endforeach


                <!-- TOMBOL SIMPAN -->
                <div class="mt-4 border-t border-orange-100 pt-5 sm:col-span-2">

                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#245477] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#173B5B]">

                        <span>💾</span>
                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </section>


        <!-- BAGIAN RAPOR ANANDA -->
        <section id="rapor"
            class="mt-8 scroll-mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-blue-200 sm:p-8">

            <!-- JUDUL RAPOR -->
            <div class="mb-6 border-b border-blue-100 pb-4">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl">
                        📚
                    </div>

                    <div>
                        <h2 class="text-xl font-black text-blue-950">
                            Rapor Ananda
                        </h2>

                        <p class="mt-1 text-xs text-slate-500">
                            Lihat hasil perkembangan dan pembelajaran ananda.
                        </p>
                    </div>

                </div>

            </div>


            <!-- DAFTAR RAPOR -->
            <div class="space-y-3">

                @forelse($anak->rapor as $rapor)

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 p-4">

                    <div>
                        <p class="font-bold text-blue-950">
                            {{ $rapor->periode->nama_periode ?? 'Periode rapor' }}
                        </p>

                        <p class="mt-1 text-xs text-slate-600">
                            {{ $rapor->status_rapor }}
                        </p>
                    </div>

                    @if($rapor->status_rapor === 'diterbitkan')

                    <a href="{{ route('rapor.show', $rapor->id_rapor) }}"
                        class="rounded-full bg-[#245477] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#173B5B]">
                        Buka & Cetak →
                    </a>

                    @else

                    <span class="rounded-full bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-700">
                        Belum diterbitkan
                    </span>

                    @endif

                </div>

                @empty

                <div class="rounded-2xl border border-dashed border-blue-200 bg-blue-50/50 px-4 py-8 text-center">

                    <div class="text-3xl">📄</div>

                    <p class="mt-3 font-bold text-blue-950">
                        Belum Ada Rapor
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Rapor ananda akan ditampilkan di sini setelah diterbitkan oleh pihak sekolah.
                    </p>

                </div>

                @endforelse

            </div>

        </section>


        <!-- KEMBALI KE ATAS -->
        <div class="mt-6 text-center">
            <a href="#top"
                onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;"
                class="text-xs font-semibold text-blue-700 transition hover:text-orange-600">
                ↑ Kembali ke atas
            </a>
        </div>

    </main>

</div>
@endsection