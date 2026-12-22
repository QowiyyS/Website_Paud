@extends('layouts.panel')

@section('title', 'Edit Rapor | KB-TK Haqqul Yaqin')
@section('page-title', 'Edit Laporan Perkembangan')
@section('page-subtitle', 'Koreksi dan pengesahan laporan perkembangan anak')

@section('panel-content')
<div class="mx-auto max-w-5xl">

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="font-bold">Form belum dapat disimpan:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KARTU IDENTITAS RAPOR & SISWA -->
    <div class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <span class="rounded-full bg-orange-100 px-3 py-1 text-[10px] font-black text-orange-800 uppercase tracking-wider">
                    {{ $rapor->periode->nama_periode }} • T.A {{ $rapor->periode->tahun_ajaran }}
                </span>
                <h2 class="mt-1.5 text-xl sm:text-2xl font-black text-blue-950">{{ $rapor->anak->nama_anak }}</h2>
                <p class="text-xs text-slate-500 font-mono mt-0.5">
                    NIS: {{ $rapor->anak->nis }} • Kelompok: <span class="font-bold text-blue-800">{{ $rapor->anak->kelompok }}</span>
                </p>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-[11px] font-extrabold text-slate-400 block uppercase tracking-wider mb-1">Status Rapor:</span>
                @if($rapor->status_rapor === 'diterbitkan')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-black text-emerald-800 uppercase shadow-sm">
                        Diterbitkan (Terpublikasi)
                    </span>
                @elseif($rapor->status_rapor === 'diajukan')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-4 py-1.5 text-xs font-black text-blue-800 uppercase shadow-sm">
                        Menunggu Pengesahan Kepsek
                    </span>
                @elseif($rapor->status_rapor === 'perlu_revisi')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-4 py-1.5 text-xs font-black text-amber-800 uppercase shadow-sm">
                        Perlu Revisi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-4 py-1.5 text-xs font-black text-slate-600 uppercase shadow-sm">
                        Draf
                    </span>
                @endif
            </div>
        </div>

        <!-- KOTAK WEWENANG & PETUNJUK -->
        <div class="mt-5 rounded-2xl border-2 p-4 sm:p-5 text-xs leading-relaxed {{ $user->isAdmin() ? 'border-blue-200 bg-blue-50/70 text-blue-950' : 'border-orange-200 bg-orange-50/70 text-orange-950' }}">
            @if($user->isAdmin())
                <p class="font-black text-blue-900 text-sm">Wewenang Kepala Sekolah</p>
                <p class="mt-1 text-slate-700">
                    Anda dapat memeriksa serta mengoreksi narasi penilaian anak ini. Anda memiliki hak tunggal untuk menekan tombol <strong>"Setujui &amp; Publikasikan Rapor"</strong> agar laporan langsung dapat dilihat dan dicetak oleh orang tua/wali murid, atau meminta revisi beserta catatan perbaikan kepada guru.
                </p>
            @else
                <p class="font-black text-orange-900 text-sm">Wewenang Guru / Pendidik</p>
                <p class="mt-1 text-slate-700">
                    Anda dapat mengedit catatan perkembangan anak ini. Sesuai kebijakan KB-TK Haqqul Yaqin, <strong>guru tidak dapat mempublikasikan rapor langsung ke wali murid</strong>. Silakan tekan <strong>"{{ $rapor->status_rapor === 'perlu_revisi' ? 'Ajukan Ulang ke Kepala Sekolah' : 'Ajukan ke Kepala Sekolah' }}"</strong> agar disahkan.
                </p>
            @endif
        </div>

        @if($rapor->catatan_revisi && ($rapor->status_rapor === 'perlu_revisi' || $user->isAdmin()))
            <div class="mt-4 rounded-2xl border-2 border-amber-300 bg-amber-50/90 p-4 sm:p-5 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 font-black uppercase tracking-wider text-amber-900">
                        Catatan Revisi dari {{ $rapor->pemeriksa->nama_lengkap ?? 'Kepala Sekolah' }}
                    </span>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-amber-900 ring-1 ring-amber-300">
                            Bagian: {{ $rapor->bagian_revisi ?: 'Keseluruhan Rapor' }}
                        </span>
                        @if($rapor->revisi_pada)
                            <span class="text-[11px] font-medium text-amber-800/80">
                                {{ \Carbon\Carbon::parse($rapor->revisi_pada)->locale('id')->translatedFormat('j M Y, H:i') }} WIB
                            </span>
                        @endif
                    </div>
                </div>
                <p class="mt-2 whitespace-pre-line text-sm font-semibold leading-relaxed text-slate-800">{{ $rapor->catatan_revisi }}</p>
            </div>
        @endif
    </div>

    <!-- FORMULIR EDIT RAPOR (SAMA DENGAN CREATE) -->
    <form id="rapor-form" action="{{ route('rapor.update', $rapor->id_rapor) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        @include('rapor._form-sections', [
            'mode' => 'edit',
            'rapor' => $rapor,
            'orderedSections' => $orderedSections,
        ])

        <!-- TOMBOL AKSI BERDASARKAN ROLE -->
        <div class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80 space-y-5">
            @if($user->isAdmin())
                <div id="panel-catatan-revisi" class="{{ $errors->has('catatan_revisi') ? '' : 'hidden' }} rounded-2xl border border-amber-300 bg-amber-50/80 p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-black uppercase tracking-wider text-amber-900">Catatan Revisi untuk Guru</p>
                            <p class="mt-0.5 text-xs text-amber-800/80">Pilih bagian rapor dan tuliskan instruksi perbaikan agar pesan tersampaikan jelas kepada guru.</p>
                        </div>
                        <button type="button" onclick="togglePanelRevisi(false)" class="rounded-lg px-2.5 py-1 text-xs font-bold text-slate-500 hover:bg-white transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="sm:col-span-1">
                            <label for="edit_bagian_revisi" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-600">Bagian yang Direvisi</label>
                            <select name="bagian_revisi" id="edit_bagian_revisi" class="w-full rounded-xl border border-amber-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-blue-950 focus:outline-none focus:ring-2 focus:ring-amber-300">
                                @php $oldBagian = old('bagian_revisi', $rapor->bagian_revisi ?: 'Keseluruhan Rapor'); @endphp
                                <option value="Keseluruhan Rapor" {{ $oldBagian === 'Keseluruhan Rapor' ? 'selected' : '' }}>Keseluruhan Rapor</option>
                                <option value="Lingkup Perkembangan" {{ $oldBagian === 'Lingkup Perkembangan' ? 'selected' : '' }}>Lingkup Perkembangan</option>
                                <option value="Dokumentasi Foto & Caption" {{ $oldBagian === 'Dokumentasi Foto & Caption' ? 'selected' : '' }}>Dokumentasi Foto &amp; Caption</option>
                                <option value="Perkembangan Agama" {{ $oldBagian === 'Perkembangan Agama' ? 'selected' : '' }}>Perkembangan Agama</option>
                                <option value="Karakter" {{ $oldBagian === 'Karakter' ? 'selected' : '' }}>Karakter</option>
                                <option value="Tumbuh Kembang" {{ $oldBagian === 'Tumbuh Kembang' ? 'selected' : '' }}>Tumbuh Kembang</option>
                                <option value="Refleksi Guru & Kehadiran" {{ $oldBagian === 'Refleksi Guru & Kehadiran' ? 'selected' : '' }}>Refleksi Guru &amp; Kehadiran</option>
                                <option value="Aspek Penilaian Tambahan" {{ $oldBagian === 'Aspek Penilaian Tambahan' ? 'selected' : '' }}>Aspek Penilaian Tambahan</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit_catatan_revisi" class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-slate-600">Instruksi / Catatan Revisi <span class="text-red-500">*</span></label>
                            <textarea name="catatan_revisi" id="edit_catatan_revisi" rows="3" placeholder="Tuliskan bagian mana yang harus diperbaiki dan apa yang perlu diubah oleh guru..." class="w-full rounded-xl border border-amber-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-300">{{ old('catatan_revisi') }}</textarea>
                        </div>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <button type="submit" name="aksi" value="revisi" onclick="return validasiCatatanRevisi()" class="rounded-full bg-amber-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm hover:bg-amber-700 active:scale-95 transition cursor-pointer">
                            Kirim Permintaan Revisi ke Guru
                        </button>
                    </div>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('rapor.index') }}" class="text-xs font-extrabold text-slate-500 hover:text-slate-800 transition">
                    ← Kembali tanpa simpan
                </a>

                <div class="flex flex-wrap items-center justify-end gap-3 w-full sm:w-auto">
                    @if($user->isAdmin())
                        <button type="submit" name="aksi" value="draf" class="rounded-full bg-slate-100 px-5 py-3 text-xs font-bold text-slate-700 hover:bg-slate-200 active:scale-95 transition cursor-pointer">
                            Simpan Catatan Narasi
                        </button>
                        <button type="button" onclick="togglePanelRevisi(true)" class="rounded-full bg-amber-50 border-2 border-amber-300 px-5 py-3 text-xs font-extrabold text-amber-800 hover:bg-amber-100 active:scale-95 transition cursor-pointer">
                            Minta Guru Revisi
                        </button>
                        <button type="submit" name="aksi" value="terbitkan" class="rounded-full bg-emerald-600 px-6 py-3 text-xs font-extrabold text-white shadow-md shadow-emerald-300 hover:bg-emerald-700 active:scale-95 transition cursor-pointer flex items-center gap-2">
                            Setujui &amp; Publikasikan Rapor
                        </button>
                    @else
                        <button type="submit" name="aksi" value="draf" class="rounded-full bg-slate-100 px-5 py-3 text-xs font-bold text-slate-700 hover:bg-slate-200 active:scale-95 transition cursor-pointer">
                            Simpan Draf
                        </button>
                        <button type="submit" name="aksi" value="ajukan" class="rounded-full bg-blue-600 px-6 py-3 text-xs font-extrabold text-white shadow-md shadow-blue-300 hover:bg-blue-700 active:scale-95 transition cursor-pointer flex items-center gap-2">
                            {{ $rapor->status_rapor === 'perlu_revisi' ? 'Ajukan Ulang ke Kepala Sekolah' : 'Ajukan ke Kepala Sekolah' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
    @include('rapor._form-scripts')
    @if($user->isAdmin())
        <script>
            function togglePanelRevisi(show) {
                const panel = document.getElementById('panel-catatan-revisi');
                if (!panel) return;
                panel.classList.toggle('hidden', !show);
                if (show) {
                    const input = document.getElementById('edit_catatan_revisi');
                    if (input) {
                        input.focus();
                        panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            }

            function validasiCatatanRevisi() {
                const input = document.getElementById('edit_catatan_revisi');
                if (!input || !input.value.trim()) {
                    alert('Silakan isi catatan revisi terlebih dahulu agar guru tahu bagian yang harus diperbaiki.');
                    if (input) input.focus();
                    return false;
                }
                return true;
            }
        </script>
    @endif
@endpush
