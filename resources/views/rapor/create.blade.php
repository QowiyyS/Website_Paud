@extends('layouts.panel')
@section('title', 'Input Rapor Baru | PAUD Haqqul Yaqin')
@section('page-title', 'Input Rapor Baru')
@section('page-subtitle', 'Isi rapor sesuai perkembangan setiap anak')
@section('panel-content')
<div class="mx-auto max-w-5xl">
@if(session('success'))<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
@if(session('error'))<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>@endif
@if($errors->any())<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><p class="font-bold">Form belum dapat disimpan:</p><ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

<form action="{{ route('rapor.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">@csrf

    <!-- IDENTITAS SISWA & PERIODE -->
    <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <p class="text-xs font-black uppercase text-orange-600">Identitas</p>
        <h2 class="mt-1 text-lg font-black text-blue-950">Anak didik dan periode</h2>
        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
            <div>
                <label class="mb-2 block text-xs font-black uppercase text-orange-600">Pilih Anak Didik</label>
                <select name="id_anak" required class="w-full rounded-xl border-2 border-orange-200 bg-white p-3 text-xs font-bold text-blue-950 focus:border-orange-400 focus:outline-none">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($anaks as $anak)
                        <option value="{{ $anak->id_anak }}" {{ old('id_anak', $selectedAnak) == $anak->id_anak ? 'selected' : '' }}>
                            {{ $anak->nama_anak }} (NIS: {{ $anak->nis }} - {{ $anak->kelompok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-black uppercase text-orange-600">Periode Triwulan</label>
                <select name="id_periode" required class="w-full rounded-xl border-2 border-orange-200 bg-white p-3 text-xs font-bold text-blue-950 focus:border-orange-400 focus:outline-none">
                    <option value="">-- Pilih Periode --</option>
                    @foreach($periodes as $p)
                        <option value="{{ $p->id_periode }}">{{ $p->nama_periode }} (T.A {{ $p->tahun_ajaran }})</option>
                    @endforeach
                </select>
            </div>
        </div>
    </section>

    <!-- A. LINGKUP PERKEMBANGAN -->
    <section data-rapor-section="lingkup" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-black text-blue-950 sm:text-lg">A. Lingkup Perkembangan</h2>
                <p class="text-xs text-slate-500">Guru menambah aspek sendiri sesuai perkembangan anak.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="tambah-aspek" class="inline-flex items-center gap-1 rounded-lg bg-orange-500 px-3 py-2 text-xs font-black text-white hover:bg-orange-600">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z"/></svg>
                    Tambah Aspek
                </button>
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <div id="aspek-list" class="mt-5 space-y-4"></div>
        <p id="aspek-kosong" class="mt-4 rounded-xl border border-dashed border-orange-200 p-5 text-center text-xs text-slate-500">Belum ada aspek ditambahkan.</p>
    </section>

    <!-- B. PERKEMBANGAN AGAMA -->
    <section data-rapor-section="agama" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 class="text-base font-black text-blue-950 sm:text-lg">B. Perkembangan Agama</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <p class="mt-1.5 text-xs text-slate-500">Kriteria yang dipakai wajib diberi satu centang sebelum rapor diajukan atau diterbitkan.</p>
        <div id="agama-tabel" class="mt-5 space-y-6"></div>
        <p class="mt-5 rounded-xl bg-orange-50/50 p-3.5 text-xs leading-6 text-slate-700"><b>Keterangan:</b> Mumtaz (Istimewa): 90–100 · Jayyid Jiddan (Sangat Baik): 80–89 · Jayyid (Baik): 70–79 · Maqbul (Cukup): 60–69</p>
    </section>

    <!-- C. KARAKTER -->
    <section data-rapor-section="karakter" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 data-section-title class="text-base font-black text-blue-950 sm:text-lg">C. Karakter</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-table-add="karakter" class="rounded-lg bg-orange-500 px-3 py-2 text-xs font-black text-white hover:bg-orange-600">+ Tambah Baris</button>
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[560px] border-collapse text-xs">
                <thead class="font-bold">
                    <tr>
                        <th rowspan="2" class="w-10 border border-black p-2">No.</th>
                        <th rowspan="2" class="min-w-[200px] border border-black p-2 text-left">Bidang Perkembangan Karakter</th>
                        <th colspan="3" class="border border-black p-2">Capaian Perkembangan Anak</th>
                        <th rowspan="2" class="w-20 border border-black p-2">Aksi</th>
                    </tr>
                    <tr>
                        <th class="w-14 border border-black p-2">MM</th>
                        <th class="w-14 border border-black p-2">C</th>
                        <th class="w-14 border border-black p-2">M</th>
                    </tr>
                </thead>
                <tbody id="karakter-rows">
                    @foreach(['Mandiri, Disiplin, dan Tanggung Jawab','Dermawan, Suka Menolong, dan Kerjasama','Percaya Diri, Kreatif, dan Pantang Menyerah','Pemimpin yang Baik dan Adil','Kebersihan, Kerapihan, dan Keamanan'] as $i=>$item)
                        <tr>
                            <td class="border border-black p-2 text-center">{{ $i + 1 }}</td>
                            <td class="border border-black p-2"><input name="karakter[{{ $i + 1 }}][item]" value="{{ $item }}" required class="w-full min-w-[180px] rounded border border-orange-200 p-2 text-xs"></td>
                            @foreach(['MM','C','M'] as $nilai)
                                <td class="border border-black p-2 text-center"><input type="radio" name="karakter[{{ $i + 1 }}][nilai]" value="{{ $nilai }}" class="h-4 w-4 accent-orange-500"></td>
                            @endforeach
                            <td class="border border-black p-2 text-center"><button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-red-700">Hapus</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs text-slate-600">Keterangan: MM = Mulai Muncul · C = Cakap · M = Mahir</p>
    </section>

    <!-- D. TUMBUH KEMBANG ANAK -->
    <section data-rapor-section="tumbuh" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 data-section-title class="text-base font-black text-blue-950 sm:text-lg">D. Tumbuh Kembang Anak</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-table-add="tumbuh" class="rounded-lg bg-orange-500 px-3 py-2 text-xs font-black text-white hover:bg-orange-600">+ Tambah Baris</button>
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[560px] border-collapse text-xs">
                <thead class="font-bold">
                    <tr>
                        <th rowspan="2" class="w-10 border border-black p-2">No.</th>
                        <th rowspan="2" class="min-w-[200px] border border-black p-2 text-left">Keadaan<br>Tumbuh Kembang</th>
                        <th colspan="3" class="border border-black p-2">Penilaian</th>
                        <th rowspan="2" class="w-20 border border-black p-2">Aksi</th>
                    </tr>
                    <tr>
                        <th class="w-16 border border-black p-2">Baik</th>
                        <th class="w-16 border border-black p-2">Cukup</th>
                        <th class="w-16 border border-black p-2">Kurang</th>
                    </tr>
                </thead>
                <tbody id="tumbuh-rows">
                    @foreach(['Tinggi Badan','Berat Badan','Lingkar Kepala','Lingkar Lengan'] as $i=>$item)
                        <tr>
                            <td class="border border-black p-2 text-center">{{ $i + 1 }}</td>
                            <td class="border border-black p-2"><input name="tumbuh_kembang[{{ $i + 1 }}][item]" value="{{ $item }}" required class="w-full min-w-[180px] rounded border border-orange-200 p-2 text-xs"></td>
                            @foreach(['Baik','Cukup','Kurang'] as $nilai)
                                <td class="border border-black p-2 text-center"><input type="radio" name="tumbuh_kembang[{{ $i + 1 }}][nilai]" value="{{ $nilai }}" class="h-4 w-4 accent-orange-500"></td>
                            @endforeach
                            <td class="border border-black p-2 text-center"><button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-red-700">Hapus</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 text-xs text-slate-600">Keterangan: Baik · Cukup · Kurang</p>
    </section>

    <!-- E. REFLEKSI GURU -->
    <section data-rapor-section="refleksi-guru" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 class="text-base font-black text-blue-950 sm:text-lg">E. Refleksi Guru</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <textarea name="refleksi_guru" rows="5" class="mt-4 w-full rounded-xl border-2 border-orange-200 p-3.5 text-sm focus:border-orange-400 focus:outline-none"></textarea>
    </section>

    <!-- F. REFLEKSI ORANG TUA -->
    <section data-rapor-section="refleksi-orang-tua" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 class="text-base font-black text-blue-950 sm:text-lg">F. Refleksi Orang Tua</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <textarea name="refleksi_orang_tua" rows="5" class="mt-4 w-full rounded-xl border-2 border-orange-200 p-3.5 text-sm focus:border-orange-400 focus:outline-none"></textarea>
    </section>

    <!-- G. KETIDAKHADIRAN -->
    <section data-rapor-section="kehadiran" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <h2 class="text-base font-black text-blue-950 sm:text-lg">G. Ketidakhadiran</h2>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-remove-section class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-2.5 py-2 text-xs font-black text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Zm1.5 4.5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Zm3 0a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0v-5a1 1 0 0 0-1-1Z"/></svg>
                    Hapus Bagian
                </button>
            </div>
        </div>
        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
            @foreach(['sakit'=>'Sakit','izin'=>'Izin','tanpa_keterangan'=>'Tanpa Keterangan'] as $key=>$label)
                <label class="text-xs font-bold text-slate-700">
                    {{ $label }}
                    <input type="number" min="0" name="kehadiran[{{ $key }}]" value="0" class="mt-1 w-full rounded-xl border border-orange-200 p-3 text-sm font-semibold text-blue-950 focus:border-orange-400 focus:outline-none">
                </label>
            @endforeach
        </div>
    </section>

    <!-- POIN PENILAIAN TAMBAHAN -->
    <div id="poin-tambahan-list" class="space-y-6"></div>
    <div class="flex justify-start">
        <button type="button" data-add-custom class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-black text-white shadow-sm hover:bg-blue-700">
            <svg aria-hidden="true" class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z"/></svg>
            Tambah Poin Penilaian
        </button>
    </div>

    <!-- BAR TOMBOL AKSI SIMPAN -->
    <div class="flex flex-col-reverse gap-3 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <a href="{{ route('rapor.index') }}" class="w-full rounded-xl px-5 py-3 text-center text-xs font-bold text-slate-500 hover:bg-slate-50 sm:w-auto">Batal</a>
        <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:justify-end sm:gap-3">
            <button name="aksi" value="draf" class="w-full cursor-pointer rounded-xl bg-slate-100 px-5 py-3 text-xs font-black text-slate-800 hover:bg-slate-200 sm:w-auto">Simpan Draf</button>
            @if(!auth()->user()->isAdmin())
                <button name="aksi" value="ajukan" class="w-full cursor-pointer rounded-xl bg-emerald-600 px-5 py-3 text-xs font-black text-white hover:bg-emerald-700 sm:w-auto">Ajukan ke Kepala Sekolah</button>
            @endif
            @if(auth()->user()->isAdmin())
                <button name="aksi" value="terbitkan" class="w-full cursor-pointer rounded-xl bg-emerald-600 px-5 py-3 text-xs font-black text-white hover:bg-emerald-700 sm:w-auto">Terbitkan Langsung</button>
            @endif
        </div>
    </div>
</form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let aspek = 0, rowId = 0;
    const levels = ['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul'];
    const root = document.getElementById('agama-tabel');
    const groups = {
        Tilawati: ['Jilid PAUD'],
        'Doa Harian': ['Asmaul Husna (1-20)', 'Do’a Melancar Ilmu', 'Do’a Kedua Orangtua', 'Do’a Kebaikan Dunia & Akhirat', 'Do’a Sebelum Makan', 'Do’a Setelah Makan', 'Do’a Sebelum Tidur', 'Do’a Bangun Tidur'],
        'Surat Pendek': ['Al-Fatihah', 'An-Naas', 'Al-Falaq', 'Al-Ikhlas']
    };

    const row = (group, item = '', displayNo = null) => {
        const i = ++rowId;
        return `<tr>
            <td class="w-10 border border-black p-2 text-center">${displayNo ?? i}</td>
            <td class="border border-black p-2">
                <input type="hidden" name="agama[${i}][kelompok]" value="${group}">
                <input required name="agama[${i}][item]" value="${item}" class="w-full min-w-[170px] rounded border border-orange-200 px-2.5 py-1.5 text-xs">
            </td>
            ${levels.map(x => `<td class="w-16 border border-black p-2 text-center"><input type="radio" name="agama[${i}][nilai]" value="${x}" class="h-4 w-4 accent-orange-500"></td>`).join('')}
            <td class="w-20 border border-black p-2 text-center">
                <button type="button" class="hapus-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-red-700">
                    <svg aria-hidden="true" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3h6l1 2h3v2h-1v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7H3V5h3l1-2Z"/></svg>Hapus
                </button>
            </td>
        </tr>`;
    };

    Object.entries(groups).forEach(([group, items], n) => {
        const id = 'agama-' + n;
        root.insertAdjacentHTML('beforeend', `<div data-group="${group}">
            <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-black text-blue-950">${n + 1}. ${group}</h3>
                <button type="button" data-add="${id}" class="rounded-lg border border-orange-300 bg-white px-3 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-50">+ Tambah Baris</button>
            </div>
            <div class="overflow-x-auto">
                <table id="${id}" class="w-full min-w-[580px] border-collapse text-xs">
                    <thead class="font-bold">
                        <tr class="bg-white">
                            <th rowspan="2" class="w-10 border border-black p-2">No.</th>
                            <th rowspan="2" class="min-w-[180px] border border-black p-2 text-left">${group === 'Tilawati' ? 'Tilawati' : group === 'Doa Harian' ? 'Hafalan Doa' : 'Hafalan Surat'}</th>
                            <th colspan="4" class="border border-black p-2">Penilaian</th>
                            <th rowspan="2" class="w-20 border border-black p-2">Aksi</th>
                        </tr>
                        <tr class="bg-white">${levels.map(x => `<th class="border border-black p-2">${x}</th>`).join('')}</tr>
                    </thead>
                    <tbody>${items.map((x, i) => row(group, x, i + 1)).join('')}</tbody>
                </table>
            </div>
        </div>`);
    });

    const renumberAgama = body => [...body.children].forEach((tr, index) => tr.firstElementChild.textContent = index + 1);
    const renumberTables = () => [...root.querySelectorAll('[data-group]')].forEach((group, index) => {
        const title = group.querySelector('h3');
        if (title) title.textContent = `${index + 1}. ${group.dataset.group}`;
    });

    root.onclick = e => {
        const add = e.target.closest('[data-add]');
        if (add) {
            const body = document.querySelector(`#${add.dataset.add} tbody`);
            body.insertAdjacentHTML('beforeend', row(add.closest('[data-group]').dataset.group, '', body.children.length + 1));
        }
        if (e.target.closest('.hapus-row')) {
            const body = e.target.closest('tbody');
            e.target.closest('tr').remove();
            renumberAgama(body);
        }
    };

    root.addEventListener('click', e => {
        if (e.target.closest('[data-remove-table]')) {
            e.target.closest('[data-group]').remove();
            renumberTables();
        }
    });

    const tableRow = (type, i, item = '') => {
        const values = type === 'karakter' ? ['MM', 'C', 'M'] : ['Baik', 'Cukup', 'Kurang'];
        const name = type === 'karakter' ? 'karakter' : 'tumbuh_kembang';
        return `<tr>
            <td class="border border-black p-2 text-center">${i}</td>
            <td class="border border-black p-2"><input name="${name}[${i}][item]" value="${item}" required class="w-full min-w-[180px] rounded border border-orange-200 p-2 text-xs"></td>
            ${values.map(v => `<td class="border border-black p-2 text-center"><input type="radio" name="${name}[${i}][nilai]" value="${v}" class="h-4 w-4 accent-orange-500"></td>`).join('')}
            <td class="border border-black p-2 text-center"><button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1.5 text-[11px] font-bold text-white hover:bg-red-700">Hapus</button></td>
        </tr>`;
    };

    const refreshSections = () => {
        document.querySelectorAll('form [data-rapor-section]').forEach((section, index) => {
            const heading = section.querySelector('h2');
            if (!heading) return;
            const base = section.dataset.raporSection === 'custom' ? '' : heading.textContent.replace(/^[A-Z]\.\s*/, '');
            heading.textContent = String.fromCharCode(65 + index) + '.' + (base ? ' ' + base : '');
        });
    };

    const arrow = (direction, label) => `<button type="button" data-move="${direction}" aria-label="${label}" title="${label}" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700">${direction === 'up' ? '↑' : '↓'}</button>`;

    document.querySelectorAll('form > section[data-rapor-section]').forEach(section => {
        const header = section.firstElementChild;
        if (!header || header.querySelector('[data-section-arrows]')) return;
        const toolbar = header.querySelector('div:last-child');
        if (!toolbar) return;
        toolbar.dataset.sectionArrows = '';
        toolbar.insertAdjacentHTML('beforeend', arrow('up', 'Pindah ke atas') + arrow('down', 'Pindah ke bawah'));
    });

    const aspekList = document.getElementById('poin-tambahan-list');
    document.querySelector('[data-add-custom]')?.addEventListener('click', () => {
        const i = ++aspek;
        document.getElementById('aspek-kosong')?.classList.add('hidden');
        aspekList.classList.remove('hidden');
        const huruf = String.fromCharCode(65 + document.querySelectorAll('form [data-rapor-section]').length);
        aspekList.insertAdjacentHTML('beforeend', `<article data-rapor-section="custom" class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
            <div class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                <div class="flex min-w-0 flex-1 items-center gap-2">
                    <h2 data-custom-title class="shrink-0 text-lg font-black text-blue-950">${huruf}.</h2>
                    <input required name="judul[${i}]" placeholder="Judul poin penilaian" class="min-w-0 flex-1 rounded-xl border border-orange-200 p-2.5 text-sm font-bold text-blue-950">
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <select name="tipe[${i}]" data-custom-type class="rounded-xl border border-orange-200 bg-white px-3 py-2 text-xs font-bold text-blue-950">
                        <option value="narasi">Uraian saja</option>
                        <option value="dokumentasi">Uraian + Dokumentasi</option>
                        <option value="tabel">Tabel Penilaian</option>
                    </select>
                    <button type="button" data-remove-custom class="rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">Hapus</button>
                </div>
            </div>
            <textarea required name="narasi[${i}]" rows="4" placeholder="Uraian poin penilaian" class="mt-3 w-full rounded-xl border border-orange-200 p-3 text-sm" data-custom-narrative></textarea>
            <div data-custom-extra class="mt-3 hidden grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <input type="file" name="foto[${i}]" accept="image/jpeg,image/png,image/webp" class="w-full min-w-0 rounded-xl border border-orange-200 p-2 text-xs">
                <input name="caption[${i}]" placeholder="Keterangan dokumentasi" class="w-full min-w-0 rounded-xl border border-orange-200 p-2.5 text-xs">
            </div>
            <div data-custom-table class="mt-3 hidden">
                <div class="flex flex-wrap items-end gap-2.5">
                    <label class="text-xs font-bold">Baris<input type="number" min="1" max="20" value="3" data-table-rows class="mt-1 block w-20 rounded-lg border border-orange-200 p-2"></label>
                    <label class="text-xs font-bold">Kolom<input type="number" min="1" max="10" value="3" data-table-cols class="mt-1 block w-20 rounded-lg border border-orange-200 p-2"></label>
                    <button type="button" data-build-table class="rounded-lg bg-orange-500 px-3.5 py-2 text-xs font-black text-white hover:bg-orange-600">Buat Tabel</button>
                </div>
                <div data-table-grid class="mt-3 overflow-x-auto"></div>
                <textarea name="tabel[${i}]" data-table-value class="hidden"></textarea>
            </div>
        </article>`);
    });

    document.addEventListener('change', e => {
        if (e.target.matches('[data-custom-type]')) {
            const card = e.target.closest('article'),
                doc = card.querySelector('[data-custom-extra]'),
                table = card.querySelector('[data-custom-table]');
            doc.classList.toggle('hidden', e.target.value !== 'dokumentasi');
            table.classList.toggle('hidden', e.target.value !== 'tabel');
            const narrative = card.querySelector('[data-custom-narrative]');
            narrative.classList.toggle('hidden', e.target.value === 'tabel');
            narrative.required = e.target.value !== 'tabel';
        }
    });

    document.addEventListener('click', e => {
        if (e.target.matches('[data-custom-delete-row]')) e.target.closest('[data-custom-row]').remove();
        if (e.target.matches('[data-build-table]')) {
            const box = e.target.closest('[data-custom-table]'),
                rows = +box.querySelector('[data-table-rows]').value,
                cols = +box.querySelector('[data-table-cols]').value,
                grid = box.querySelector('[data-table-grid]'),
                output = box.querySelector('[data-table-value]');
            let html = '<table class="w-full min-w-[440px] table-auto border-collapse border border-black text-xs"><tbody>';
            for (let r = 0; r < rows; r++) {
                html += '<tr data-custom-row>';
                for (let c = 0; c < cols; c++) html += '<td class="border border-black p-1"><input data-cell class="w-full min-w-28 border border-orange-200 p-2 ' + (r === 0 ? 'font-bold' : '') + '" placeholder="' + (r === 0 ? 'Judul kolom' : 'Isi baris') + '"></td>';
                html += '<td class="w-16 border border-black p-1 text-center"><button type="button" data-custom-delete-row class="rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white">Hapus</button></td></tr>';
            }
            grid.innerHTML = html + '</tbody></table>';
            const sync = () => output.value = [...grid.querySelectorAll('[data-custom-row]')].map(row => [...row.querySelectorAll('[data-cell]')].map(input => input.value).join(' | ')).join('\n');
            grid.addEventListener('input', sync);
            sync();
        }
    });

    const renumberRows = body => [...body.children].forEach((row, index) => { row.firstElementChild.textContent = index + 1; });
    document.querySelectorAll('[data-table-add]').forEach(button => button.onclick = () => {
        const type = button.dataset.tableAdd,
            body = document.getElementById(type === 'karakter' ? 'karakter-rows' : 'tumbuh-rows');
        body.insertAdjacentHTML('beforeend', tableRow(type, body.children.length + 1));
    });

    document.addEventListener('click', e => {
        const move = e.target.closest('[data-move]');
        if (move) {
            const section = move.closest('[data-rapor-section]');
            const sibling = move.dataset.move === 'up' ? section.previousElementSibling : section.nextElementSibling;
            if (sibling?.matches('[data-rapor-section]')) {
                if (move.dataset.move === 'up') section.parentElement.insertBefore(section, sibling);
                else section.parentElement.insertBefore(sibling, section);
                refreshSections();
            }
        }
        if (e.target.closest('.hapus-table-row')) {
            const body = e.target.closest('tbody');
            e.target.closest('tr').remove();
            renumberRows(body);
        }
        if (e.target.closest('[data-remove-section]')) {
            e.target.closest('[data-rapor-section]').remove();
            refreshSections();
        }
        if (e.target.closest('[data-remove-custom]')) {
            e.target.closest('article').remove();
        }
    });

    refreshSections();

    document.getElementById('tambah-aspek')?.addEventListener('click', () => {
        const i = ++aspek;
        document.getElementById('aspek-kosong').classList.add('hidden');
        document.getElementById('aspek-list').insertAdjacentHTML('beforeend', `<article class="rounded-2xl border border-orange-200 bg-[#FFFDFC] p-4">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <input required name="judul[${i}]" placeholder="Nama aspek perkembangan" class="w-full min-w-0 flex-1 rounded-xl border border-orange-200 p-2.5 text-sm font-bold text-blue-950">
                <button type="button" data-remove-custom class="w-fit shrink-0 rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-700">Hapus Aspek</button>
            </div>
            <textarea required name="narasi[${i}]" rows="5" placeholder="Uraian poin perkembangan anak" class="mt-3 w-full rounded-xl border border-orange-200 p-3 text-sm"></textarea>
            <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <input type="file" name="foto[${i}]" accept="image/jpeg,image/png,image/webp" class="w-full min-w-0 rounded-xl border border-orange-200 bg-white p-2 text-xs">
                <input name="caption[${i}]" placeholder="Keterangan dokumentasi (opsional)" class="w-full min-w-0 rounded-xl border border-orange-200 bg-white p-2.5 text-xs">
            </div>
        </article>`);
        refreshSections();
    });
});
</script>
@endpush
