@extends('layouts.panel')

@section('title', 'Edit Rapor | PAUD Haqqul Yaqin')
@section('page-title', 'Edit Rapor Triwulan')
@section('page-subtitle', 'Koreksi dan pengesahan laporan perkembangan anak')

@section('panel-content')

    <div class="mx-auto max-w-4xl">

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-bold">Form belum dapat disimpan:</p>
                <ul class="mt-1 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <!-- KARTU IDENTITAS RAPOR & SISWA -->
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-orange-200/80 sm:rounded-[2.5rem] sm:p-8">
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div class="min-w-0">
                    <span class="inline-block rounded-full bg-orange-100 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-orange-800">
                        {{ $rapor->periode->nama_periode }} • T.A {{ $rapor->periode->tahun_ajaran }}
                    </span>
                    <h2 class="mt-1.5 break-words text-xl font-black text-blue-950 sm:text-2xl">{{ $rapor->anak->nama_anak }}</h2>
                    <p class="mt-0.5 font-mono text-xs text-slate-500">NIS: {{ $rapor->anak->nis }} • Kelompok: <span class="font-bold text-blue-800">{{ $rapor->anak->kelompok }}</span></p>
                </div>

                <div class="text-left sm:shrink-0 sm:text-right">
                    <span class="mb-1 block text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Status Rapor:</span>
                    @if($rapor->status_rapor === 'diterbitkan')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-4 py-1.5 text-xs font-black uppercase text-emerald-800 shadow-sm">
                            Diterbitkan (Terpublikasi)
                        </span>
                    @elseif($rapor->status_rapor === 'diajukan')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-4 py-1.5 text-xs font-black uppercase text-blue-800 shadow-sm">
                            Menunggu Pengesahan Kepsek
                        </span>
                    @elseif($rapor->status_rapor === 'perlu_revisi')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-4 py-1.5 text-xs font-black uppercase text-amber-800 shadow-sm">
                            Perlu Revisi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-4 py-1.5 text-xs font-black uppercase text-slate-600 shadow-sm">
                            Draf
                        </span>
                    @endif
                </div>
            </div>

            <!-- KOTAK WEWENANG & PETUNJUK -->
            <div class="mt-6 rounded-2xl border-2 p-4 text-xs leading-relaxed sm:p-5 {{ $user->isAdmin() ? 'border-blue-200 bg-blue-50/70 text-blue-950' : 'border-orange-200 bg-orange-50/70 text-orange-950' }}">
                @if($user->isAdmin())
                    <p class="text-sm font-black text-blue-900">
                        Wewenang Kepala Sekolah
                    </p>
                    <p class="mt-1 text-slate-700">
                        Anda dapat memeriksa serta mengoreksi narasi penilaian anak ini. Anda memiliki hak tunggal untuk menekan tombol <strong>"Setujui &amp; Publikasikan Rapor"</strong> agar laporan langsung dapat dilihat dan dicetak oleh orang tua/wali murid, atau meminta revisi jika masih memerlukan perbaikan guru.
                    </p>
                @else
                    <p class="text-sm font-black text-orange-900">
                        Wewenang Guru / Pendidik
                    </p>
                    <p class="mt-1 text-slate-700">
                        Anda dapat mengedit catatan perkembangan anak ini. Sesuai kebijakan PAUD Haqqul Yaqin, <strong>guru tidak dapat mempublikasikan rapor langsung ke wali murid</strong>. Silakan tekan <strong>"Ajukan ke Kepala Sekolah"</strong> agar disahkan.
                    </p>
                @endif
            </div>
        </div>

        <!-- FORMULIR EDIT RAPOR -->
        <form action="{{ route('rapor.update', $rapor->id_rapor) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- BLOK-BLOK ASPEK PENILAIAN -->
            @foreach($rapor->bagian as $bagian)
                <div class="rapor-aspek rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:rounded-[2.5rem] sm:p-8">
                    <input type="hidden" name="hapus_aspek[{{ $bagian->urutan }}]" value="0">

                    <div class="mb-4 flex flex-col gap-2.5 border-b-2 border-orange-100 pb-3.5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-500 text-xs font-black text-white shadow-sm">
                                {{ $bagian->urutan }}
                            </span>
                            <input name="judul[{{ $bagian->urutan }}]" value="{{ old('judul.'.$bagian->urutan, $bagian->judul_bagian) }}" class="min-w-0 flex-1 rounded-xl border border-orange-200 px-3 py-2 text-sm font-black text-blue-950 focus:outline-none focus:ring-2 focus:ring-orange-300">
                        </div>
                        <div class="flex shrink-0 items-center justify-between gap-3 sm:justify-end">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-orange-500">Aspek {{ $bagian->urutan }}</span>
                            <button type="button" onclick="const card=this.closest('.rapor-aspek'); card.querySelector('[name^=hapus_aspek]').value='1'; card.classList.add('hidden')" class="rounded-lg border border-rose-200 bg-rose-50/50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">Hapus aspek</button>
                        </div>
                    </div>

                    <div>
                        <label for="narasi_{{ $bagian->urutan }}" class="mb-2 block text-xs font-extrabold text-slate-600">
                            Uraian Narasi Capaian &amp; Catatan Khusus Anak:
                        </label>
                        <textarea
                            name="narasi[{{ $bagian->urutan }}]"
                            id="narasi_{{ $bagian->urutan }}"
                            rows="4"
                            required
                            class="w-full rounded-2xl border-2 border-orange-200/80 bg-[#FFF8ED]/40 p-3.5 text-xs font-medium leading-relaxed text-slate-800 transition focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-200 sm:p-4">{{ old('narasi.'.$bagian->urutan, $bagian->isi_narasi) }}</textarea>
                    </div>

                    <div class="mt-4 rounded-2xl border border-orange-200 bg-orange-50/40 p-3.5 sm:p-4">
                        <label class="block text-xs font-extrabold text-slate-600">Dokumentasi foto aspek</label>
                        @if($bagian->lokasi_file)
                            <img src="{{ asset('storage/' . $bagian->lokasi_file) }}" alt="Dokumentasi" class="mt-2.5 max-h-48 w-auto max-w-full rounded-xl object-contain">
                        @endif
                        <input type="file" name="foto[{{ $bagian->urutan }}]" accept="image/jpeg,image/png,image/webp" class="mt-2.5 w-full min-w-0 rounded-xl border border-orange-200 bg-white p-2 text-xs">
                        <input name="caption[{{ $bagian->urutan }}]" value="{{ old('caption.'.$bagian->urutan, $bagian->caption) }}" placeholder="Keterangan foto (opsional)" class="mt-2 w-full min-w-0 rounded-xl border border-orange-200 bg-white px-3 py-2 text-xs">
                        @if($bagian->lokasi_file)
                            <label class="mt-2.5 flex items-center gap-2 text-xs font-semibold text-rose-700"><input type="checkbox" name="hapus_foto[{{ $bagian->urutan }}]" value="1"> Hapus foto lama</label>
                        @endif
                    </div>
                </div>
            @endforeach

            <div id="aspek-tambahan-edit" class="space-y-6"></div>
            <button type="button" id="tambah-aspek-edit" class="w-full cursor-pointer rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/50 px-5 py-4 text-sm font-black text-orange-700 transition hover:bg-orange-100">
                + Tambah Aspek Penilaian
            </button>

            <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
                <h2 class="text-lg font-black text-blue-950">B. Perkembangan Agama</h2>
                @foreach($rapor->penilaian_agama ?? [] as $i => $nilai)
                    <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <input name="agama[{{ $i }}][item]" value="{{ $nilai['item'] ?? '' }}" class="w-full rounded-xl border border-orange-200 p-3 text-xs">
                        <select name="agama[{{ $i }}][nilai]" class="w-full rounded-xl border border-orange-200 bg-white p-3 text-xs">
                            <option {{ ($nilai['nilai'] ?? '') === 'Mumtaz' ? 'selected' : '' }}>Mumtaz</option>
                            <option {{ ($nilai['nilai'] ?? '') === 'Jayyid Jiddan' ? 'selected' : '' }}>Jayyid Jiddan</option>
                            <option {{ ($nilai['nilai'] ?? '') === 'Jayyid' ? 'selected' : '' }}>Jayyid</option>
                            <option {{ ($nilai['nilai'] ?? '') === 'Maqbul' ? 'selected' : '' }}>Maqbul</option>
                        </select>
                    </div>
                @endforeach
                <p class="mt-4 text-xs text-slate-600">Mumtaz: 90–100 · Jayyid Jiddan: 80–89 · Jayyid: 70–79 · Maqbul: 60–69</p>
            </section>

            <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
                <h2 class="text-lg font-black text-blue-950">C. Refleksi Guru</h2>
                <textarea name="refleksi_guru" rows="5" class="mt-3 w-full rounded-xl border border-orange-200 p-3 text-sm">{{ old('refleksi_guru', $rapor->refleksi_guru) }}</textarea>
            </section>

            <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
                <h2 class="text-lg font-black text-blue-950">D. Refleksi Orang Tua</h2>
                <textarea name="refleksi_orang_tua" rows="8" class="mt-3 w-full rounded-xl border border-orange-200 p-3 text-sm">{{ old('refleksi_orang_tua', $rapor->refleksi_orang_tua) }}</textarea>
            </section>

            <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:p-6">
                <h2 class="text-lg font-black text-blue-950">E. Kehadiran</h2>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    @foreach(['sakit' => 'Sakit', 'izin' => 'Izin', 'tanpa_keterangan' => 'Tanpa Keterangan'] as $key => $label)
                        <label class="text-xs font-bold text-slate-700">
                            {{ $label }}
                            <input type="number" min="0" name="kehadiran[{{ $key }}]" value="{{ old('kehadiran.'.$key, $rapor->kehadiran[$key] ?? 0) }}" class="mt-1 w-full rounded-xl border border-orange-200 p-3 text-sm">
                        </label>
                    @endforeach
                </div>
            </section>

            <!-- TOMBOL AKSI BERDASARKAN ROLE -->
            <div class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:rounded-[2.5rem] sm:p-6">
                <div class="flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">
                    <a href="{{ route('rapor.index') }}" class="w-full py-2 text-center text-xs font-extrabold text-slate-500 transition hover:text-slate-800 sm:w-auto">
                        ← Kembali tanpa simpan
                    </a>

                    <div class="flex w-full flex-col items-stretch justify-end gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center sm:gap-3">
                        @if($user->isAdmin())
                            <button type="submit" name="aksi" value="draf" class="w-full cursor-pointer rounded-full bg-slate-100 px-5 py-3 text-center text-xs font-bold text-slate-700 transition hover:bg-slate-200 active:scale-95 sm:w-auto">
                                Simpan Catatan Narasi
                            </button>

                            <button type="submit" name="aksi" value="revisi" class="w-full cursor-pointer rounded-full border-2 border-amber-300 bg-amber-50 px-5 py-3 text-center text-xs font-extrabold text-amber-800 transition hover:bg-amber-100 active:scale-95 sm:w-auto">
                                Minta Guru Revisi
                            </button>

                            <button type="submit" name="aksi" value="terbitkan" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-emerald-600 px-6 py-3 text-xs font-extrabold text-white shadow-md shadow-emerald-300 transition hover:bg-emerald-700 active:scale-95 sm:w-auto">
                                Setujui &amp; Publikasikan Rapor
                            </button>
                        @else
                            <button type="submit" name="aksi" value="draf" class="w-full cursor-pointer rounded-full bg-slate-100 px-5 py-3 text-center text-xs font-bold text-slate-700 transition hover:bg-slate-200 active:scale-95 sm:w-auto">
                                Simpan Draf
                            </button>

                            <button type="submit" name="aksi" value="ajukan" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3 text-xs font-extrabold text-white shadow-md shadow-blue-300 transition hover:bg-blue-700 active:scale-95 sm:w-auto">
                                Ajukan ke Kepala Sekolah
                            </button>
                        @endif
                    </div>
                </div>
            </div>

        </form>

    </div>

@push('scripts')
<script>
    document.getElementById('tambah-aspek-edit').addEventListener('click', () => {
        const root = document.getElementById('aspek-tambahan-edit');
        const urutan = 100 + root.children.length;
        root.insertAdjacentHTML('beforeend', `<div class="rapor-aspek rounded-3xl bg-white p-4 shadow-sm ring-1 ring-orange-200/80 sm:rounded-[2.5rem] sm:p-6">
            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center">
                <input name="judul[${urutan}]" required placeholder="Nama aspek penilaian" class="w-full min-w-0 flex-1 rounded-xl border border-orange-200 px-3 py-2 text-sm font-black text-blue-950">
                <button type="button" onclick="this.closest('.rapor-aspek').remove()" class="w-fit shrink-0 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">Hapus</button>
            </div>
            <textarea name="narasi[${urutan}]" required rows="4" placeholder="Uraian perkembangan..." class="w-full rounded-2xl border-2 border-orange-200/80 p-3.5 text-xs"></textarea>
            <input type="file" name="foto[${urutan}]" accept="image/jpeg,image/png,image/webp" class="mt-3 w-full min-w-0 rounded-xl border border-orange-200 p-2 text-xs">
            <input name="caption[${urutan}]" placeholder="Keterangan foto (opsional)" class="mt-2 w-full min-w-0 rounded-xl border border-orange-200 px-3 py-2 text-xs">
        </div>`);
    });
</script>
@endpush

@endsection
