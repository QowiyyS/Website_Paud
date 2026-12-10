@php
    $isSub = !empty($isLingkupItem);
    $inputKey = 'b' . $bagian->id_blok;
    $tipe = old("tipe.$inputKey", $bagian->jenis_bagian ?: 'narasi');
    $isiTabel = $tipe === 'tabel' ? old("tabel.$inputKey", $bagian->isi_narasi) : '';
    $isiNarasi = $tipe !== 'tabel' ? old("narasi.$inputKey", $bagian->isi_narasi) : '';
@endphp
<article
    @if($isSub)
        data-lingkup-item="1"
        data-section-key="body:{{ $bagian->id_blok }}"
        data-section-type="lingkup_item"
        data-input-key="{{ $inputKey }}"
        class="rounded-2xl border border-orange-200/80 bg-orange-50/20 p-4"
    @else
        data-rapor-section="custom"
        data-section-key="body:{{ $bagian->id_blok }}"
        data-section-type="tambahan"
        data-input-key="{{ $inputKey }}"
        class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80"
    @endif
>
    <input type="hidden" name="posisi[{{ $inputKey }}]" value="">
    <div class="flex flex-wrap items-center gap-2">
        @if($isSub)
            <span data-lingkup-number class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-orange-100 px-2 text-xs font-black text-orange-800">{{ $subNumber ?? 1 }}.</span>
        @else
            <h2 data-section-heading class="flex h-8 items-center text-base sm:text-lg font-black text-blue-950"></h2>
        @endif
        <input required name="judul[{{ $inputKey }}]" value="{{ old("judul.$inputKey", $bagian->judul_bagian) }}" placeholder="{{ $isSub ? 'Judul aspek perkembangan' : 'Judul poin penilaian' }}" class="h-9 min-w-[180px] flex-1 rounded-xl border border-orange-200 bg-white px-3 text-xs sm:text-sm font-bold text-blue-950">
        <select name="tipe[{{ $inputKey }}]" data-custom-type class="h-9 rounded-xl border border-orange-200 bg-white px-3 text-xs font-bold">
            <option value="narasi" {{ $tipe === 'narasi' ? 'selected' : '' }}>Uraian saja</option>
            <option value="dokumentasi" {{ $tipe === 'dokumentasi' ? 'selected' : '' }}>Uraian + Dokumentasi</option>
            <option value="tabel" {{ $tipe === 'tabel' ? 'selected' : '' }}>Tabel Penilaian</option>
        </select>
        <button type="button" {{ $isSub ? 'data-remove-lingkup-item' : 'data-remove-custom' }} class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus</button>
        <span data-section-arrows class="inline-flex items-center gap-1">
            <button type="button" {{ $isSub ? 'data-move-lingkup=up' : 'data-move=up' }} aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
            <button type="button" {{ $isSub ? 'data-move-lingkup=down' : 'data-move=down' }} aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
        </span>
    </div>

    <!-- MODEL 1 & 2: NARASI -->
    <textarea name="narasi[{{ $inputKey }}]" rows="4" placeholder="{{ $isSub ? 'Uraian perkembangan anak pada aspek ini...' : 'Uraian poin penilaian' }}" data-custom-narrative {{ $tipe === 'tabel' ? '' : 'required' }} class="mt-3 w-full rounded-xl border border-orange-200 bg-white p-3 text-xs sm:text-sm {{ $tipe === 'tabel' ? 'hidden' : '' }}">{{ $isiNarasi }}</textarea>

    <!-- MODEL 2: DOKUMENTASI FOTO -->
    <div data-custom-extra class="mt-3 {{ $tipe === 'dokumentasi' ? '' : 'hidden' }}">
        <div data-photo-box class="rounded-xl border border-orange-200 bg-orange-50/50 p-3.5">
            <p class="text-xs font-bold text-orange-800">Dokumentasi foto (Rasio 4:5 Portrait)</p>
            <p class="mt-0.5 text-[11px] text-slate-600">Maksimal 10 MB per foto. Klik <strong>Atur Crop 4:5</strong> untuk memilih bagian foto yang ditampilkan.</p>

            @if($bagian->lokasi_file || $bagian->dokumentasi->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-3">
                    @if($bagian->lokasi_file)
                        <div data-existing-photo-card class="w-32 text-center">
                            <img src="{{ asset('storage/' . $bagian->lokasi_file) }}" data-existing-photo-img data-original-src="{{ asset('storage/' . $bagian->lokasi_file) }}" alt="Dokumentasi" class="w-full rounded-xl object-cover border border-orange-200 bg-white" style="aspect-ratio: 4 / 5;">
                            <input type="file" name="foto_crop_utama[{{ $inputKey }}]" data-existing-crop-input class="hidden" accept="image/jpeg,image/png,image/webp">
                            <button type="button" data-crop-existing class="mt-1.5 w-full rounded-lg bg-blue-600 px-2 py-1 text-[10px] font-bold text-white hover:bg-blue-700 transition cursor-pointer">Atur Crop 4:5</button>
                            <input name="caption_utama[{{ $inputKey }}]" value="{{ old("caption_utama.$inputKey", $bagian->caption) }}" placeholder="Caption foto (opsional)" class="mt-1.5 w-full rounded-lg border border-orange-200 bg-white px-2 py-1 text-[11px]">
                        </div>
                    @endif
                    @foreach($bagian->dokumentasi as $dokumentasi)
                        <div data-existing-photo-card class="w-32 text-center">
                            <img src="{{ asset('storage/' . $dokumentasi->lokasi_file) }}" data-existing-photo-img data-original-src="{{ asset('storage/' . $dokumentasi->lokasi_file) }}" alt="Dokumentasi" class="w-full rounded-xl object-cover border border-orange-200 bg-white" style="aspect-ratio: 4 / 5;">
                            <input type="file" name="foto_crop_dok[{{ $dokumentasi->id_dokumentasi }}]" data-existing-crop-input class="hidden" accept="image/jpeg,image/png,image/webp">
                            <button type="button" data-crop-existing class="mt-1.5 w-full rounded-lg bg-blue-600 px-2 py-1 text-[10px] font-bold text-white hover:bg-blue-700 transition cursor-pointer">Atur Crop 4:5</button>
                            <input name="caption_dok[{{ $dokumentasi->id_dokumentasi }}]" value="{{ old("caption_dok.{$dokumentasi->id_dokumentasi}", $dokumentasi->caption) }}" placeholder="Caption foto (opsional)" class="mt-1.5 w-full rounded-lg border border-orange-200 bg-white px-2 py-1 text-[11px]">
                        </div>
                    @endforeach
                </div>
                <label class="mt-2 inline-flex items-center gap-2 text-xs font-semibold text-rose-700">
                    <input type="checkbox" name="hapus_foto[{{ $inputKey }}]" value="1" class="accent-rose-600"> Hapus semua foto lama
                </label>
            @endif

            <div data-photo-list class="mt-3 space-y-2">
                <div data-photo-row class="flex flex-wrap min-h-9 items-center gap-2 rounded-xl">
                    <input type="file" name="foto[{{ $inputKey }}][]" accept="image/jpeg,image/png,image/webp" data-photo-input class="h-9 min-w-[160px] flex-1 rounded-xl border border-orange-200 bg-white px-2 py-1.5 text-xs">
                    <button type="button" data-photo-add class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-500 text-base font-black text-white hover:bg-orange-600 cursor-pointer">+</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODEL 3: TABEL PENILAIAN -->
    <div data-custom-table class="mt-3 {{ $tipe === 'tabel' ? '' : 'hidden' }}">
        <div class="flex flex-wrap items-end gap-2">
            <label class="text-xs font-bold text-slate-700">Baris
                <input type="number" min="1" max="20" value="3" data-table-rows class="mt-1 block w-20 rounded-lg border border-orange-200 bg-white p-1.5 text-xs">
            </label>
            <label class="text-xs font-bold text-slate-700">Kolom
                <input type="number" min="1" max="10" value="2" data-table-cols class="mt-1 block w-20 rounded-lg border border-orange-200 bg-white p-1.5 text-xs">
            </label>
            <button type="button" data-build-table class="inline-flex h-8 items-center rounded-lg bg-orange-500 px-3 text-xs font-bold text-white hover:bg-orange-600 cursor-pointer">Buat / Atur Ulang Tabel</button>
            <button type="button" data-custom-add-row class="hidden inline-flex h-8 items-center rounded-lg border border-orange-300 bg-orange-50 px-3 text-xs font-bold text-orange-700 hover:bg-orange-100 cursor-pointer">+ Tambah Baris</button>
        </div>
        <div data-table-settings class="mt-3 grid gap-2 sm:grid-cols-2"></div>
        <div data-table-grid class="mt-3 overflow-x-auto"></div>
        <textarea data-table-note rows="2" placeholder="Keterangan tabel (opsional, misal: Baik · Cukup · Kurang)" class="mt-3 hidden w-full rounded-xl border border-orange-200 bg-white p-2.5 text-xs"></textarea>
        <textarea name="tabel[{{ $inputKey }}]" data-table-value class="hidden">{{ $isiTabel }}</textarea>
    </div>
</article>
