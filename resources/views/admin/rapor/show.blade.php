@extends('layouts.panel')

@section('title', 'Pemeriksaan Rapor | KB-TK Haqqul Yaqin')
@section('page-title', 'Detail & Pengesahan Rapor')

@section('panel-content')

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h2 class="text-xl font-black text-blue-950">Rapor: {{ $rapor->anak->nama_anak ?? '-' }}</h2>
            <p class="text-xs text-slate-500">
                Kelompok: <strong>{{ $rapor->anak->kelompok ?? '-' }}</strong> · Periode: <strong>{{ $rapor->periode->nama_periode ?? '' }} ({{ $rapor->periode->tahun_ajaran ?? '' }})</strong> · Guru Penyusun: <strong>{{ $rapor->pembuat->nama_lengkap ?? '-' }}</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('rapor.show', $rapor->id_rapor) }}" target="_blank" class="rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-xs font-bold text-blue-900 shadow-sm hover:bg-blue-100 transition">
                Cetak / Pratinjau Rapor
            </a>
            <a href="{{ route('admin.rapor.index') }}" class="rounded-xl border border-orange-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 shadow-sm hover:bg-orange-50 transition">
                ← Kembali
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-bold text-red-700 shadow-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- PANEL STATUS & PENGESAHAN -->
    <div class="rounded-3xl border-2 border-orange-200/80 bg-white p-6 shadow-sm mb-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Status Dokumen Rapor</span>
                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $badgeStyle = match($rapor->status_rapor) {
                            'draf' => 'bg-slate-100 text-slate-700',
                            'diajukan' => 'bg-amber-100 text-amber-900 ring-1 ring-amber-300',
                            'perlu_revisi' => 'bg-red-100 text-red-800 ring-1 ring-red-300',
                            'disetujui' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-300',
                            'diterbitkan' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <span class="rounded-full px-3 py-1 text-xs font-black uppercase {{ $badgeStyle }}">
                        {{ str_replace('_', ' ', $rapor->status_rapor) }}
                    </span>
                    @if($rapor->disetujui_pada)
                        <span class="text-xs text-slate-500">• Disetujui: {{ $rapor->disetujui_pada }}</span>
                    @endif
                    @if($rapor->diterbitkan_pada)
                        <span class="text-xs font-bold text-emerald-700">• Diterbitkan: {{ $rapor->diterbitkan_pada }}</span>
                    @endif
                </div>
            </div>

            <!-- TOMBOL AKSI PENGESAHAN -->
            <div class="flex flex-wrap items-center gap-2">
                @if($rapor->status_rapor === 'diajukan')
                    <form action="{{ route('admin.rapor.setujui', $rapor->id_rapor) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-blue-700 transition cursor-pointer" onclick="return confirm('Setujui rapor ini? Status akan berubah menjadi Disetujui.')">
                            Setujui Rapor
                        </button>
                    </form>
                    <button type="button" onclick="document.getElementById('form-revisi-admin').classList.toggle('hidden')" class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-xs font-bold text-amber-900 shadow-sm hover:bg-amber-100 transition cursor-pointer">
                        Minta Revisi ke Guru
                    </button>
                    <a href="{{ route('rapor.edit', $rapor->id_rapor) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                        Edit Langsung
                    </a>
                @endif

                @if($rapor->status_rapor === 'disetujui')
                    <form action="{{ route('admin.rapor.terbitkan', $rapor->id_rapor) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700 transition cursor-pointer" onclick="return confirm('Terbitkan rapor agar dapat dilihat dan diunduh oleh wali murid?')">
                            Terbitkan ke Wali Murid
                        </button>
                    </form>
                    <button type="button" onclick="document.getElementById('form-revisi-admin').classList.toggle('hidden')" class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-xs font-bold text-amber-900 shadow-sm hover:bg-amber-100 transition cursor-pointer">
                        Minta Revisi ke Guru
                    </button>
                @endif
            </div>
        </div>

        @if(in_array($rapor->status_rapor, ['diajukan', 'disetujui'], true))
            <div id="form-revisi-admin" class="{{ $errors->has('catatan_revisi') ? '' : 'hidden' }} mt-5 rounded-2xl border border-amber-200 bg-amber-50/70 p-5">
                <form action="{{ route('admin.rapor.revisi', $rapor->id_rapor) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider text-amber-900">Kirim Catatan Revisi ke Guru</p>
                        <p class="mt-0.5 text-xs text-amber-800/80">Jelaskan bagian rapor yang perlu diperbaiki serta arahannya agar guru dapat segera menindaklanjuti.</p>
                    </div>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label for="bagian_revisi" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-600">Bagian yang Direvisi</label>
                            <select name="bagian_revisi" id="bagian_revisi" class="w-full rounded-xl border border-amber-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-blue-950 focus:outline-none focus:ring-2 focus:ring-amber-300">
                                <option value="Keseluruhan Rapor" {{ old('bagian_revisi') === 'Keseluruhan Rapor' ? 'selected' : '' }}>Keseluruhan Rapor</option>
                                <option value="Lingkup Perkembangan" {{ old('bagian_revisi') === 'Lingkup Perkembangan' ? 'selected' : '' }}>Lingkup Perkembangan</option>
                                <option value="Dokumentasi Foto & Caption" {{ old('bagian_revisi') === 'Dokumentasi Foto & Caption' ? 'selected' : '' }}>Dokumentasi Foto &amp; Caption</option>
                                <option value="Perkembangan Agama" {{ old('bagian_revisi') === 'Perkembangan Agama' ? 'selected' : '' }}>Perkembangan Agama</option>
                                <option value="Karakter" {{ old('bagian_revisi') === 'Karakter' ? 'selected' : '' }}>Karakter</option>
                                <option value="Tumbuh Kembang" {{ old('bagian_revisi') === 'Tumbuh Kembang' ? 'selected' : '' }}>Tumbuh Kembang</option>
                                <option value="Refleksi Guru & Kehadiran" {{ old('bagian_revisi') === 'Refleksi Guru & Kehadiran' ? 'selected' : '' }}>Refleksi Guru &amp; Kehadiran</option>
                                <option value="Aspek Penilaian Tambahan" {{ old('bagian_revisi') === 'Aspek Penilaian Tambahan' ? 'selected' : '' }}>Aspek Penilaian Tambahan</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="catatan_revisi" class="mb-1.5 block text-[11px] font-bold uppercase tracking-wider text-slate-600">Instruksi / Catatan Revisi <span class="text-red-500">*</span></label>
                            <textarea name="catatan_revisi" id="catatan_revisi" rows="3" required placeholder="Contoh: Mohon lengkapi narasi pada poin 1 Lingkup Perkembangan dan perbaiki posisi crop foto kegiatan..." class="w-full rounded-xl border border-amber-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-300">{{ old('catatan_revisi') }}</textarea>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" onclick="document.getElementById('form-revisi-admin').classList.add('hidden')" class="rounded-xl px-4 py-2 text-xs font-bold text-slate-600 hover:bg-white transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="rounded-xl bg-amber-600 px-5 py-2 text-xs font-bold text-white shadow-sm hover:bg-amber-700 transition cursor-pointer">
                            Kirim Permintaan Revisi
                        </button>
                    </div>
                </form>
            </div>
        @endif

        @if($rapor->catatan_revisi)
            <div class="mt-5 rounded-2xl border border-red-200/80 bg-red-50/60 p-4 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-black uppercase tracking-wider text-red-800">
                        Catatan Revisi Terakhir · {{ $rapor->bagian_revisi ?: 'Keseluruhan Rapor' }}
                    </span>
                    <span class="text-[11px] text-slate-500">
                        {{ $rapor->pemeriksa->nama_lengkap ?? 'Kepala Sekolah' }}
                        @if($rapor->revisi_pada)
                            · {{ \Carbon\Carbon::parse($rapor->revisi_pada)->locale('id')->translatedFormat('j M Y, H:i') }}
                        @endif
                    </span>
                </div>
                <p class="mt-1.5 whitespace-pre-line font-medium text-slate-800">{{ $rapor->catatan_revisi }}</p>
            </div>
        @endif

        @if($rapor->status_rapor === 'diterbitkan')
            <div class="mt-6 border-t border-orange-100 pt-5">
                <form action="{{ route('admin.rapor.buka-ulang', $rapor->id_rapor) }}" method="POST" class="space-y-3">
                    @csrf
                    <label class="block text-xs font-bold uppercase tracking-wider text-red-600">
                        Buka Ulang Rapor Terbit (Bila ada kesalahan atau revisi mendesak)
                    </label>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                        <select name="bagian_revisi" class="sm:w-52 rounded-xl border border-red-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-blue-950 focus:outline-none focus:ring-2 focus:ring-red-300">
                            <option value="Keseluruhan Rapor">Keseluruhan Rapor</option>
                            <option value="Lingkup Perkembangan">Lingkup Perkembangan</option>
                            <option value="Dokumentasi Foto & Caption">Dokumentasi Foto &amp; Caption</option>
                            <option value="Perkembangan Agama">Perkembangan Agama</option>
                            <option value="Karakter">Karakter</option>
                            <option value="Tumbuh Kembang">Tumbuh Kembang</option>
                            <option value="Refleksi Guru & Kehadiran">Refleksi Guru &amp; Kehadiran</option>
                        </select>
                        <input type="text" name="alasan" required placeholder="Tuliskan bagian yang salah & arahan revisi untuk guru..."
                               class="w-full flex-1 rounded-xl border border-red-200 bg-red-50/30 px-4 py-2.5 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-300">
                        <button type="submit" class="shrink-0 rounded-xl bg-red-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer" onclick="return confirm('Buka ulang rapor ini? Status akan dikembalikan ke Perlu Revisi dan catatan akan dikirim ke guru.')">
                            Buka Ulang Revisi
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- ISI BLOK NARASI PERKEMBANGAN -->
    <div class="rounded-3xl border border-orange-200/80 bg-white p-6 sm:p-8 shadow-sm mb-6">
        <h3 class="text-base font-black text-blue-950 mb-1">Capaian Perkembangan Anak</h3>
        <p class="text-xs text-slate-500 mb-6">Uraian naratif penilaian hasil belajar triwulan yang diinput guru.</p>

        <div class="space-y-4">
            @forelse($rapor->blok as $blok)
                <div class="rounded-2xl border border-orange-100 bg-[#FFF8ED]/50 p-5">
                    @include('rapor._bagian-tambahan', ['bagian' => $blok, 'huruf' => (string) $loop->iteration])
                </div>
            @empty
                <p class="py-6 text-center text-xs text-slate-400">Belum ada aspek penilaian tambahan yang diinput.</p>
            @endforelse
        </div>
    </div>

    <!-- RIWAYAT PERUBAHAN -->
    <div class="rounded-3xl border border-orange-200/80 bg-white p-6 shadow-sm">
        <h3 class="text-base font-black text-blue-950 mb-1">Riwayat Perubahan Dokumen</h3>
        <p class="text-xs text-slate-500 mb-4">Catatan otomatis setiap kali narasi diedit atau status rapor dibuka ulang.</p>

        <div class="divide-y divide-orange-100/80">
            @forelse($rapor->riwayat as $log)
                <div class="py-3 text-xs">
                    <div class="flex items-center justify-between text-slate-500 font-mono text-[11px] mb-1">
                        <span>{{ $log->waktu_perubahan }}</span>
                        <span class="font-bold text-orange-600">{{ $log->pengguna->nama_lengkap ?? 'Sistem / Admin' }}</span>
                    </div>
                    <p class="font-semibold text-slate-800">{{ $log->isi_sesudah }}</p>
                </div>
            @empty
                <p class="py-6 text-center text-xs text-slate-400">Belum ada riwayat perubahan yang tercatat.</p>
            @endforelse
        </div>
    </div>

@endsection
