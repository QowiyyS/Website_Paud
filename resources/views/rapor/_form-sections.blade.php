@php
    $isEdit = ($mode ?? 'create') === 'edit';
    $raporData = $rapor ?? null;

    // Default data untuk mode create
    $defaultAgamaGroups = [
        'Tilawati' => ['Jilid PAUD'],
        'Doa Harian' => [
            'Asmaul Husna (1-20)',
            'Do’a Melancar Ilmu',
            'Do’a Kedua Orangtua',
            'Do’a Kebaikan Dunia & Akhirat',
            'Do’a Sebelum Makan',
            'Do’a Setelah Makan',
            'Do’a Sebelum Tidur',
            'Do’a Bangun Tidur',
        ],
        'Surat Pendek' => ['Al-Fatihah', 'An-Naas', 'Al-Falaq', 'Al-Ikhlas'],
    ];
    $defaultKarakter = [
        'Mandiri, Disiplin, dan Tanggung Jawab',
        'Dermawan, Suka Menolong, dan Kerjasama',
        'Percaya Diri, Kreatif, dan Pantang Menyerah',
        'Pemimpin yang Baik dan Adil',
        'Kebersihan, Kerapihan, dan Keamanan',
    ];
    $defaultTumbuh = [
        'Tinggi Badan',
        'Berat Badan',
        'Lingkar Kepala',
        'Lingkar Lengan',
    ];

    // Siapkan data agama per kelompok
    $agamaLevels = ['Mumtaz', 'Jayyid Jiddan', 'Jayyid', 'Maqbul'];
    $agamaGroups = [];
    if ($isEdit && $raporData) {
        $rawAgama = collect($raporData->penilaian_agama ?? [])->filter(fn ($r) => !empty(trim((string) ($r['item'] ?? ''))));
        if ($rawAgama->isNotEmpty()) {
            foreach ($rawAgama as $row) {
                $grp = trim((string) ($row['kelompok'] ?? '')) ?: 'Penilaian Agama';
                $agamaGroups[$grp][] = [
                    'item' => (string) ($row['item'] ?? ''),
                    'nilai' => (string) ($row['nilai'] ?? ''),
                ];
            }
        } else {
            foreach ($defaultAgamaGroups as $grp => $items) {
                foreach ($items as $item) {
                    $agamaGroups[$grp][] = ['item' => $item, 'nilai' => ''];
                }
            }
        }
    } else {
        foreach ($defaultAgamaGroups as $grp => $items) {
            foreach ($items as $item) {
                $agamaGroups[$grp][] = ['item' => $item, 'nilai' => ''];
            }
        }
    }

    // Siapkan data karakter
    $karakterRows = [];
    if ($isEdit && $raporData) {
        $rawKarakter = collect($raporData->karakter ?? [])->filter(fn ($r) => !empty(trim((string) ($r['item'] ?? ''))));
        if ($rawKarakter->isNotEmpty()) {
            foreach ($rawKarakter as $row) {
                $karakterRows[] = ['item' => (string) ($row['item'] ?? ''), 'nilai' => (string) ($row['nilai'] ?? '')];
            }
        } else {
            foreach ($defaultKarakter as $item) {
                $karakterRows[] = ['item' => $item, 'nilai' => ''];
            }
        }
    } else {
        foreach ($defaultKarakter as $item) {
            $karakterRows[] = ['item' => $item, 'nilai' => ''];
        }
    }

    // Siapkan data tumbuh kembang
    $tumbuhRows = [];
    if ($isEdit && $raporData) {
        $rawTumbuh = collect($raporData->tumbuh_kembang ?? [])->filter(fn ($r) => !empty(trim((string) ($r['item'] ?? ''))));
        if ($rawTumbuh->isNotEmpty()) {
            foreach ($rawTumbuh as $row) {
                $tumbuhRows[] = ['item' => (string) ($row['item'] ?? ''), 'nilai' => (string) ($row['nilai'] ?? '')];
            }
        } else {
            foreach ($defaultTumbuh as $item) {
                $tumbuhRows[] = ['item' => $item, 'nilai' => ''];
            }
        }
    } else {
        foreach ($defaultTumbuh as $item) {
            $tumbuhRows[] = ['item' => $item, 'nilai' => ''];
        }
    }

    // Daftar section yang dirender sesuai urutan
    $sectionsToRender = $orderedSections ?? [
        ['type' => 'standar', 'key' => 'lingkup', 'bagian' => null],
        ['type' => 'standar', 'key' => 'agama', 'bagian' => null],
        ['type' => 'standar', 'key' => 'karakter', 'bagian' => null],
        ['type' => 'standar', 'key' => 'tumbuh', 'bagian' => null],
        ['type' => 'standar', 'key' => 'refleksi-guru', 'bagian' => null],
        ['type' => 'standar', 'key' => 'refleksi-orang-tua', 'bagian' => null],
        ['type' => 'standar', 'key' => 'kehadiran', 'bagian' => null],
    ];

    $agamaRowCounter = 0;
    $customKeyCounter = 0;
@endphp

<div id="rapor-sections-container" class="space-y-6">
    @foreach($sectionsToRender as $sec)
        @if($sec['type'] === 'standar')
            @switch($sec['key'])
                @case('lingkup')
                    @php $lingkupItems = $sec['items'] ?? []; @endphp
                    <section data-rapor-section="lingkup" data-section-key="lingkup" data-section-type="standar" data-input-key="lingkup" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 data-section-heading class="text-lg font-black text-blue-950">Lingkup Perkembangan</h2>
                                <p class="text-xs text-slate-500">Tambahkan aspek perkembangan di bawah bagian ini (bernomor 1, 2, 3, dst).</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-add-lingkup-item class="inline-flex h-8 items-center gap-1 rounded-lg bg-orange-500 px-3 text-xs font-bold text-white hover:bg-orange-600 transition cursor-pointer">
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z"/></svg>
                                    Tambah Aspek
                                </button>
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">
                                    Hapus Bagian
                                </button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>

                        <div id="lingkup-aspek-list" class="mt-4 space-y-3">
                            @foreach($lingkupItems as $subBagian)
                                @include('rapor._custom-card', [
                                    'bagian' => $subBagian,
                                    'isLingkupItem' => true,
                                    'subNumber' => $loop->iteration,
                                ])
                            @endforeach
                        </div>
                        <p id="lingkup-aspek-kosong" class="mt-4 rounded-xl border border-dashed border-orange-200 p-4 text-center text-xs text-slate-500 {{ count($lingkupItems) > 0 ? 'hidden' : '' }}">
                            Belum ada aspek perkembangan. Klik <strong>+ Tambah Aspek</strong> untuk menambahkan poin 1, 2, 3, dst.
                        </p>
                    </section>
                    @break

                @case('agama')
                    <section data-rapor-section="agama" data-section-key="agama" data-section-type="standar" data-input-key="agama" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 data-section-heading class="text-lg font-black text-blue-950">Perkembangan Agama</h2>
                                <p class="mt-1 text-xs text-slate-500">Kriteria yang dipakai wajib diberi satu centang sebelum rapor diajukan atau diterbitkan.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">
                                    Hapus Bagian
                                </button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>

                        <div id="agama-tabel" class="mt-5 space-y-6">
                            @foreach($agamaGroups as $groupName => $items)
                                @php $tableId = 'agama-group-' . $loop->index; @endphp
                                <div data-agama-group="{{ $groupName }}">
                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                        <h3 class="text-sm font-black text-slate-800">{{ $loop->iteration }}. {{ $groupName }}</h3>
                                        <button type="button" data-agama-add="{{ $tableId }}" class="rounded-lg border border-orange-300 bg-orange-50/50 px-3 py-1 text-xs font-bold text-orange-700 hover:bg-orange-100 transition cursor-pointer">
                                            + Tambah Baris
                                        </button>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table id="{{ $tableId }}" class="w-full border-collapse text-xs">
                                            <thead class="font-bold">
                                                <tr class="bg-white">
                                                    <th rowspan="2" class="border border-black p-2 w-12">No.</th>
                                                    <th rowspan="2" class="border border-black p-2 text-left min-w-[180px]">
                                                        {{ $groupName === 'Tilawati' ? 'Tilawati' : ($groupName === 'Doa Harian' ? 'Hafalan Doa' : ($groupName === 'Surat Pendek' ? 'Hafalan Surat' : $groupName)) }}
                                                    </th>
                                                    <th colspan="4" class="border border-black p-2">Penilaian</th>
                                                    <th rowspan="2" class="border border-black p-2 w-20">Aksi</th>
                                                </tr>
                                                <tr class="bg-white">
                                                    @foreach($agamaLevels as $lvl)
                                                        <th class="border border-black p-2">{{ $lvl }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($items as $row)
                                                    @php $agamaRowCounter++; @endphp
                                                    <tr>
                                                        <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                                                        <td class="border border-black p-2">
                                                            <input type="hidden" name="agama[{{ $agamaRowCounter }}][kelompok]" value="{{ $groupName }}">
                                                            <input required name="agama[{{ $agamaRowCounter }}][item]" value="{{ $row['item'] }}" class="w-full rounded border border-orange-200 px-2 py-1 text-xs">
                                                        </td>
                                                        @foreach($agamaLevels as $lvl)
                                                            <td class="border border-black p-2 text-center">
                                                                <input type="radio" name="agama[{{ $agamaRowCounter }}][nilai]" value="{{ $lvl }}" {{ ($row['nilai'] ?? '') === $lvl ? 'checked' : '' }} class="h-4 w-4 accent-orange-500">
                                                            </td>
                                                        @endforeach
                                                        <td class="border border-black p-2 text-center">
                                                            <button type="button" class="hapus-agama-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-4 rounded-xl bg-orange-50/40 p-3 text-xs leading-6 text-slate-700">
                            <b>Keterangan:</b> Mumtaz (Istimewa): 90–100 · Jayyid Jiddan (Sangat Baik): 80–89 · Jayyid (Baik): 70–79 · Maqbul (Cukup): 60–69
                        </p>
                    </section>
                    @break

                @case('karakter')
                    <section data-rapor-section="karakter" data-section-key="karakter" data-section-type="standar" data-input-key="karakter" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 data-section-heading class="text-lg font-black text-blue-950">Karakter</h2>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-table-add="karakter" class="inline-flex h-8 items-center rounded-lg bg-orange-500 px-3 text-xs font-bold text-white hover:bg-orange-600 transition cursor-pointer">+ Tambah Baris</button>
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus Bagian</button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full border-collapse text-xs">
                                <thead class="font-bold">
                                    <tr>
                                        <th rowspan="2" class="border border-black p-2 w-12">No.</th>
                                        <th rowspan="2" class="border border-black p-2 text-left min-w-[180px]">Bidang Perkembangan Karakter</th>
                                        <th colspan="3" class="border border-black p-2">Capaian Perkembangan Anak</th>
                                        <th rowspan="2" class="border border-black p-2 w-20">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th class="border border-black p-2">MM</th>
                                        <th class="border border-black p-2">C</th>
                                        <th class="border border-black p-2">M</th>
                                    </tr>
                                </thead>
                                <tbody id="karakter-rows">
                                    @foreach($karakterRows as $i => $row)
                                        <tr>
                                            <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                                            <td class="border border-black p-2">
                                                <input name="karakter[{{ $i + 1 }}][item]" value="{{ $row['item'] }}" required class="w-full rounded border border-orange-200 p-2 text-xs">
                                            </td>
                                            @foreach(['MM', 'C', 'M'] as $nilai)
                                                <td class="border border-black p-2 text-center">
                                                    <input type="radio" name="karakter[{{ $i + 1 }}][nilai]" value="{{ $nilai }}" {{ ($row['nilai'] ?? '') === $nilai ? 'checked' : '' }} class="h-4 w-4 accent-orange-500">
                                                </td>
                                            @endforeach
                                            <td class="border border-black p-2 text-center">
                                                <button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="mt-3 text-xs text-slate-600">Keterangan: MM = Mulai Muncul · C = Cakap · M = Mahir</p>
                    </section>
                    @break

                @case('tumbuh')
                    <section data-rapor-section="tumbuh" data-section-key="tumbuh" data-section-type="standar" data-input-key="tumbuh" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 data-section-heading class="text-lg font-black text-blue-950">Tumbuh Kembang Anak</h2>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-table-add="tumbuh" class="inline-flex h-8 items-center rounded-lg bg-orange-500 px-3 text-xs font-bold text-white hover:bg-orange-600 transition cursor-pointer">+ Tambah Baris</button>
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus Bagian</button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full border-collapse text-xs">
                                <thead class="font-bold">
                                    <tr>
                                        <th rowspan="2" class="border border-black p-2 w-12">No.</th>
                                        <th rowspan="2" class="border border-black p-2 text-left min-w-[180px]">Keadaan<br>Tumbuh Kembang</th>
                                        <th colspan="3" class="border border-black p-2">Penilaian</th>
                                        <th rowspan="2" class="border border-black p-2 w-20">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th class="border border-black p-2">Baik</th>
                                        <th class="border border-black p-2">Cukup</th>
                                        <th class="border border-black p-2">Kurang</th>
                                    </tr>
                                </thead>
                                <tbody id="tumbuh-rows">
                                    @foreach($tumbuhRows as $i => $row)
                                        <tr>
                                            <td class="border border-black p-2 text-center">{{ $loop->iteration }}</td>
                                            <td class="border border-black p-2">
                                                <input name="tumbuh_kembang[{{ $i + 1 }}][item]" value="{{ $row['item'] }}" required class="w-full rounded border border-orange-200 p-2 text-xs">
                                            </td>
                                            @foreach(['Baik', 'Cukup', 'Kurang'] as $nilai)
                                                <td class="border border-black p-2 text-center">
                                                    <input type="radio" name="tumbuh_kembang[{{ $i + 1 }}][nilai]" value="{{ $nilai }}" {{ ($row['nilai'] ?? '') === $nilai ? 'checked' : '' }} class="h-4 w-4 accent-orange-500">
                                                </td>
                                            @endforeach
                                            <td class="border border-black p-2 text-center">
                                                <button type="button" class="hapus-table-row inline-flex items-center gap-1 rounded-md bg-red-600 px-2 py-1 text-[11px] font-bold text-white hover:bg-red-700 cursor-pointer">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="mt-3 text-xs text-slate-600">Keterangan: Baik · Cukup · Kurang</p>
                    </section>
                    @break

                @case('refleksi-guru')
                    <section data-rapor-section="refleksi-guru" data-section-key="refleksi-guru" data-section-type="standar" data-input-key="refleksi-guru" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 data-section-heading class="text-lg font-black text-blue-950">Refleksi Guru</h2>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus Bagian</button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>
                        <textarea name="refleksi_guru" rows="5" placeholder="Tuliskan refleksi guru untuk perkembangan anak..." class="mt-4 w-full rounded-xl border-2 border-orange-200 p-4 text-sm">{{ old('refleksi_guru', $raporData->refleksi_guru ?? '') }}</textarea>
                    </section>
                    @break

                @case('refleksi-orang-tua')
                    <section data-rapor-section="refleksi-orang-tua" data-section-key="refleksi-orang-tua" data-section-type="standar" data-input-key="refleksi-orang-tua" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 data-section-heading class="text-lg font-black text-blue-950">Refleksi Orang Tua</h2>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus Bagian</button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>
                        <textarea name="refleksi_orang_tua" rows="5" placeholder="Kosongkan jika ingin diisi orang tua secara tertulis pada lembar cetak..." class="mt-4 w-full rounded-xl border-2 border-orange-200 p-4 text-sm">{{ old('refleksi_orang_tua', $raporData->refleksi_orang_tua ?? '') }}</textarea>
                    </section>
                    @break

                @case('kehadiran')
                    <section data-rapor-section="kehadiran" data-section-key="kehadiran" data-section-type="standar" data-input-key="kehadiran" class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-orange-200/80">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 data-section-heading class="text-lg font-black text-blue-950">Ketidakhadiran</h2>
                            <div class="flex flex-wrap items-center gap-1.5 ml-auto shrink-0">
                                <button type="button" data-remove-section class="inline-flex h-8 items-center rounded-lg bg-red-600 px-3 text-xs font-bold text-white hover:bg-red-700 transition cursor-pointer">Hapus Bagian</button>
                                <span data-section-arrows class="inline-flex items-center gap-1">
                                    <button type="button" data-move="up" aria-label="Pindah ke atas" title="Pindah ke atas" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↑</button>
                                    <button type="button" data-move="down" aria-label="Pindah ke bawah" title="Pindah ke bawah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-black text-white hover:bg-blue-700 disabled:opacity-40 cursor-pointer">↓</button>
                                </span>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3">
                            @foreach(['sakit' => 'Sakit', 'izin' => 'Izin', 'tanpa_keterangan' => 'Tanpa Keterangan'] as $key => $label)
                                <label class="text-xs font-bold text-slate-700">
                                    {{ $label }}
                                    <input type="number" min="0" name="kehadiran[{{ $key }}]" value="{{ old('kehadiran.' . $key, $raporData->kehadiran[$key] ?? 0) }}" class="mt-1 w-full rounded-xl border border-orange-200 p-3">
                                </label>
                            @endforeach
                        </div>
                    </section>
                    @break
            @endswitch
        @elseif($sec['type'] === 'tambahan' && !empty($sec['bagian']))
            @include('rapor._custom-card', [
                'bagian' => $sec['bagian'],
                'isLingkupItem' => false,
            ])
        @endif
    @endforeach
</div>

<div class="flex flex-wrap items-center justify-start gap-2">
    <button type="button" data-add-custom class="inline-flex h-8 items-center gap-1 rounded-lg bg-blue-600 px-3 text-xs font-bold text-white shadow-sm hover:bg-blue-700 transition cursor-pointer">
        <svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z"/></svg>
        Tambah Poin Penilaian
    </button>
</div>

<!-- MODAL EDITOR CROP FOTO 4:5 PORTRAIT -->
<div id="photo-cropper-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/75 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-3xl bg-white p-5 shadow-2xl ring-1 ring-orange-200">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-black text-blue-950">Atur Posisi Foto (Rasio 4:5 Portrait)</h3>
                <p class="text-[11px] text-slate-500">Geser foto atau atur zoom untuk memilih bagian yang tetap terlihat.</p>
            </div>
            <button type="button" data-crop-close class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-100 text-sm font-black text-slate-600 hover:bg-slate-200 cursor-pointer">✕</button>
        </div>

        <div class="mt-4 flex justify-center">
            <div id="cropper-viewport" class="relative overflow-hidden rounded-2xl border-2 border-orange-400 bg-slate-900 select-none cursor-grab active:cursor-grabbing" style="width: 280px; height: 350px; max-width: 100%; aspect-ratio: 4 / 5; touch-action: none;">
                <img id="cropper-image" alt="Pratinjau crop" draggable="false" class="pointer-events-none absolute left-0 top-0 max-w-none origin-top-left" style="max-width: none;">
                <!-- Garis bantu 3x3 -->
                <div class="pointer-events-none absolute inset-0 grid grid-cols-3 grid-rows-3">
                    <div class="border-r border-b border-white/40"></div>
                    <div class="border-r border-b border-white/40"></div>
                    <div class="border-b border-white/40"></div>
                    <div class="border-r border-b border-white/40"></div>
                    <div class="border-r border-b border-white/40"></div>
                    <div class="border-b border-white/40"></div>
                    <div class="border-r border-white/40"></div>
                    <div class="border-r border-white/40"></div>
                    <div></div>
                </div>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-3">
            <span class="text-xs font-bold text-slate-600">Zoom</span>
            <input id="cropper-zoom" type="range" min="1" max="3" step="0.01" value="1" class="flex-1 accent-orange-500">
            <span id="cropper-zoom-label" class="w-11 text-right text-xs font-bold text-slate-700">100%</span>
        </div>

        <div class="mt-4 flex items-center justify-between gap-2">
            <button type="button" data-crop-reset class="inline-flex h-8 items-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Reset</button>
            <div class="flex items-center gap-2">
                <button type="button" data-crop-close class="inline-flex h-8 items-center rounded-lg bg-slate-100 px-3 text-xs font-bold text-slate-600 hover:bg-slate-200 cursor-pointer">Batal</button>
                <button type="button" data-crop-apply class="inline-flex h-8 items-center rounded-lg bg-orange-500 px-4 text-xs font-bold text-white hover:bg-orange-600 cursor-pointer">Terapkan Crop 4:5</button>
            </div>
        </div>
    </div>
</div>
