<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\BodyRaport;
use App\Models\HeadRaport;
use App\Models\PeriodeRapor;
use App\Models\RaporSection;
use App\Models\RiwayatPerubahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RaporController extends Controller
{
    /**
     * Tampilkan daftar rapor anak (untuk Admin dan Guru).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $periodeId = $request->query('periode');
        $status = $request->query('status');

        $periodes = PeriodeRapor::orderBy('id_periode', 'asc')->get();

        $query = HeadRaport::with(['anak', 'periode', 'pembuat', 'pemeriksa', 'penyetuju'])
            ->when(!$user->isAdmin(), function ($query) use ($user) {
                $anakIds = $this->anakUntukPengguna($user)->pluck('id_anak');
                $query->where(function ($sub) use ($anakIds, $user) {
                    $sub->whereIn('id_anak', $anakIds)
                        ->orWhere('dibuat_oleh', $user->id_pengguna);
                });
            })
            ->when($user->isAdmin(), function ($query) {
                $query->orderByRaw("CASE WHEN status_rapor = 'diajukan' AND dibaca_admin_pada IS NULL THEN 0 ELSE 1 END");
            }, function ($query) {
                $query->orderByRaw("CASE WHEN status_rapor = 'perlu_revisi' AND dibaca_guru_pada IS NULL THEN 0 ELSE 1 END");
            })
            ->orderByDesc(DB::raw("COALESCE(revisi_pada, diajukan_pada, dibuat_pada)"))
            ->orderByDesc('id_rapor');

        if ($periodeId) {
            $query->where('id_periode', $periodeId);
        }

        if ($status) {
            $query->where('status_rapor', $status);
        }

        $rapors = $query->paginate(15)->withQueryString();

        return view('rapor.index', compact('rapors', 'periodes', 'user', 'periodeId', 'status'));
    }

    /**
     * Form buat rapor baru.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $anaks = $this->anakUntukPengguna($user);
        $periodes = PeriodeRapor::orderBy('id_periode', 'asc')->get();
        $selectedAnak = $request->query('anak');

        return view('rapor.create', compact('anaks', 'periodes', 'selectedAnak'));
    }

    private function anakUntukPengguna($user)
    {
        if ($user->isAdmin()) {
            return Anak::orderBy('kelompok')->orderBy('nama_anak')->get();
        }

        $nama = strtoupper($user->nama_lengkap ?? '');
        $kelompok = str_contains($nama, 'TATA') ? 'KB' : (str_contains($nama, 'DEWI') || str_contains($nama, 'ZEDA') ? 'TK' : null);

        return $kelompok
            ? Anak::whereRaw('UPPER(kelompok) LIKE ?', [$kelompok . '%'])->orderBy('nama_anak')->get()
            : Anak::whereRaw('1 = 0')->get();
    }

    private const STANDARD_SECTION_KEYS = [
        'lingkup', 'agama', 'karakter', 'tumbuh',
        'refleksi-guru', 'refleksi-orang-tua', 'kehadiran',
    ];

    /**
     * Bangun daftar section terurut untuk tampilan edit dan show rapor.
     * Menggunakan tabel rapor_section jika tersedia, dengan fallback rapi untuk rapor lama.
     */
    public static function buildOrderedSections(HeadRaport $rapor): array
    {
        $bagianList = $rapor->relationLoaded('bagian')
            ? $rapor->bagian
            : $rapor->bagian()->with('dokumentasi')->get();
        $bagianById = $bagianList->keyBy('id_blok');

        $sections = Schema::hasTable('rapor_section')
            ? ($rapor->relationLoaded('sections') ? $rapor->sections : $rapor->sections()->get())
            : collect();

        if ($sections->isNotEmpty()) {
            $ordered = [];
            $usedBlokIds = [];
            $lingkupItems = [];

            // Kumpulkan sub-aspek Lingkup Perkembangan sesuai urutannya
            foreach ($sections as $section) {
                if ($section->section_type === 'lingkup_item' && $section->id_blok) {
                    $bagian = $bagianById->get($section->id_blok);
                    if ($bagian) {
                        $usedBlokIds[$bagian->id_blok] = true;
                        $lingkupItems[] = $bagian;
                    }
                }
            }

            $lingkupAttached = false;
            foreach ($sections as $section) {
                if ($section->section_type === 'lingkup_item') {
                    continue;
                }

                if ($section->section_type === 'standar') {
                    if (in_array($section->section_key, self::STANDARD_SECTION_KEYS, true)) {
                        $entry = [
                            'type' => 'standar',
                            'key' => $section->section_key,
                            'bagian' => null,
                        ];
                        if ($section->section_key === 'lingkup') {
                            $entry['items'] = $lingkupItems;
                            $lingkupAttached = true;
                        }
                        $ordered[] = $entry;
                    }
                    continue;
                }

                if ($section->section_type === 'tambahan' && $section->id_blok) {
                    $bagian = $bagianById->get($section->id_blok);
                    if ($bagian) {
                        $usedBlokIds[$bagian->id_blok] = true;
                        $ordered[] = [
                            'type' => 'tambahan',
                            'key' => 'body:' . $bagian->id_blok,
                            'bagian' => $bagian,
                        ];
                    }
                }
            }

            // Jika ada lingkup_item tetapi section 'lingkup' tidak ada, masukkan ke awal sebagai lingkup
            if (!$lingkupAttached && !empty($lingkupItems)) {
                array_unshift($ordered, [
                    'type' => 'standar',
                    'key' => 'lingkup',
                    'bagian' => null,
                    'items' => $lingkupItems,
                ]);
            }

            // Fallback: pastikan tidak ada body_raport yang tertinggal
            foreach ($bagianList as $bagian) {
                if (!isset($usedBlokIds[$bagian->id_blok])) {
                    $ordered[] = [
                        'type' => 'tambahan',
                        'key' => 'body:' . $bagian->id_blok,
                        'bagian' => $bagian,
                    ];
                }
            }

            return $ordered;
        }

        // Fallback untuk rapor lama yang dibuat sebelum tabel rapor_section ada
        $earlyBagian = $bagianList->filter(fn ($b) => (int) $b->urutan <= 7)->values()->all();
        $lateBagian = $bagianList->filter(fn ($b) => (int) $b->urutan > 7);

        $ordered = [
            ['type' => 'standar', 'key' => 'lingkup', 'bagian' => null, 'items' => $earlyBagian],
        ];

        foreach (['agama', 'karakter', 'tumbuh', 'refleksi-guru', 'refleksi-orang-tua', 'kehadiran'] as $stdKey) {
            $ordered[] = ['type' => 'standar', 'key' => $stdKey, 'bagian' => null];
        }

        foreach ($lateBagian as $bagian) {
            $ordered[] = [
                'type' => 'tambahan',
                'key' => 'body:' . $bagian->id_blok,
                'bagian' => $bagian,
            ];
        }

        return $ordered;
    }

    /**
     * Normalize optional global section payload without changing legacy storage flow.
     */
    private function normalizeSections(Request $request, ?int $raporId = null): ?array
    {
        if (!$request->has('sections')) {
            return null;
        }

        $sections = $request->validate([
            'sections' => 'required|array',
            'sections.*' => 'required|array:key,type,input_key,position',
            'sections.*.key' => 'required|string|max:100',
            'sections.*.type' => 'required|in:standar,tambahan,lingkup_item',
            'sections.*.input_key' => 'required|string|max:100',
            'sections.*.position' => 'required|integer|min:1',
        ])['sections'];

        $keys = [];
        $inputKeys = [];
        $positions = [];
        $normalized = [];
        $hasMetadataTable = Schema::hasTable('rapor_section');

        foreach ($sections as $section) {
            $key = $section['key'];
            $type = $section['type'];
            $inputKey = $section['input_key'];
            $position = (int) $section['position'];

            if (isset($keys[$key])) {
                throw ValidationException::withMessages(['sections' => 'Section key duplikat.']);
            }
            if (isset($inputKeys[$inputKey])) {
                throw ValidationException::withMessages(['sections' => 'input_key duplikat.']);
            }
            if (isset($positions[$position])) {
                throw ValidationException::withMessages(['sections' => 'Position section duplikat.']);
            }
            $keys[$key] = true;
            $inputKeys[$inputKey] = true;
            $positions[$position] = true;

            if ($type === 'standar') {
                if (!in_array($key, self::STANDARD_SECTION_KEYS, true) || $inputKey !== $key) {
                    throw ValidationException::withMessages(['sections' => 'Identity section standar tidak valid.']);
                }
                $normalized[] = compact('key', 'type', 'inputKey', 'position') + [
                    'id_blok' => null,
                    'is_new' => false,
                ];
                continue;
            }

            if (preg_match('/^body:(\\d+)$/', $key, $match)) {
                $idBlok = (int) $match[1];
                if ($idBlok < 1) {
                    throw ValidationException::withMessages(['sections' => 'ID body tidak valid.']);
                }
                if ($raporId === null) {
                    throw ValidationException::withMessages(['sections' => 'Store tidak boleh mengirim identity body lama.']);
                }
                if (!BodyRaport::where('id_blok', $idBlok)->where('id_rapor', $raporId)->exists()) {
                    throw ValidationException::withMessages(['sections' => 'Body section bukan milik rapor.']);
                }
                $normalized[] = compact('key', 'type', 'inputKey', 'position') + [
                    'id_blok' => $idBlok,
                    'is_new' => false,
                ];
                continue;
            }

            if (preg_match('/^new:([0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12})$/i', $key, $match)) {
                $normalized[] = compact('key', 'type', 'inputKey', 'position') + [
                    'id_blok' => null,
                    'is_new' => true,
                    'uuid' => Str::lower($match[1]),
                ];
                continue;
            }

            throw ValidationException::withMessages(['sections' => 'Identity section tambahan tidak valid.']);
        }

        return [
            'available' => $hasMetadataTable,
            'items' => $normalized,
        ];
    }

    /**
     * Simpan rapor baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_anak'    => 'required|exists:anak,id_anak',
            'id_periode' => 'required|exists:periode_rapor,id_periode',
            'aksi'       => 'required|in:draf,ajukan,terbitkan',
            'narasi'     => 'nullable|array',
            'narasi.*'   => 'nullable|string',
            'judul'      => 'nullable|array',
            'judul.*'    => 'required|string|max:150',
            'foto'       => 'nullable|array',
            'foto.*'     => 'nullable|array',
            'foto.*.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'caption'    => 'nullable|array',
            'caption.*'  => 'nullable|string|max:255',
            'caption_foto' => 'nullable|array',
            'caption_foto.*' => 'nullable|array',
            'caption_foto.*.*' => 'nullable|string|max:255',
            'tipe'       => 'nullable|array',
            'tipe.*'     => 'nullable|in:narasi,dokumentasi,tabel',
            'tabel'      => 'nullable|array',
            'tabel.*'    => 'nullable|string|max:20000',
            'posisi'       => 'nullable|array',
            'posisi.*'     => 'nullable|integer|min:1|distinct',
            'agama' => 'nullable|array',
            'agama.*.kelompok' => 'nullable|string|max:100',
            'agama.*.item' => 'required|string|max:150',
            'agama.*.nilai' => 'nullable|in:Mumtaz,Jayyid Jiddan,Jayyid,Maqbul',
            'karakter' => 'nullable|array',
            'karakter.*.item' => 'required|string|max:150',
            'karakter.*.nilai' => 'nullable|in:MM,C,M',
            'tumbuh_kembang' => 'nullable|array',
            'tumbuh_kembang.*.item' => 'required|string|max:100',
            'tumbuh_kembang.*.nilai' => 'nullable|in:Baik,Cukup,Kurang',
            'refleksi_guru' => 'nullable|string',
            'refleksi_orang_tua' => 'nullable|string',
            'kehadiran' => 'nullable|array',
            'kehadiran.*' => 'nullable|integer|min:0',
        ], [
            'catatan_revisi.required_if' => 'Catatan revisi wajib diisi agar guru mengetahui bagian yang perlu diperbaiki.',
            'catatan_revisi.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        // Optional: legacy requests without sections[] keep existing storage flow.
        $globalSections = $this->normalizeSections($request);
        if ($globalSections !== null && $globalSections['items'] === []) {
            throw ValidationException::withMessages(['sections' => 'Payload sections tidak boleh kosong.']);
        }

        $user = Auth::user();
        if (!$this->anakUntukPengguna($user)->contains('id_anak', $request->id_anak)) {
            abort(403, 'Guru hanya dapat membuat rapor untuk kelompok siswa yang menjadi tanggung jawabnya.');
        }

        // Validasi hak publikasi: hanya Admin (Kepsek) yang boleh langsung menerbitkan
        if ($request->aksi === 'terbitkan' && !$user->isAdmin()) {
            abort(403, 'Guru tidak memiliki hak untuk menyetujui dan mempublikasikan rapor. Rapor harus diajukan ke Kepala Sekolah.');
        }

        // Cek apakah rapor untuk anak & periode ini sudah ada
        $cek = HeadRaport::where('id_anak', $request->id_anak)
            ->where('id_periode', $request->id_periode)
            ->first();

        if ($cek) {
            return back()->withInput()->with('error', 'Rapor untuk anak dan periode triwulan tersebut sudah pernah dibuat. Silakan edit rapor yang sudah ada.');
        }

        DB::beginTransaction();
        try {
            $status = match ($request->aksi) {
                'ajukan'    => 'diajukan',
                'terbitkan' => 'diterbitkan',
                default     => 'draf',
            };

            $rapor = new HeadRaport();
            $rapor->id_anak      = $request->id_anak;
            $rapor->id_periode   = $request->id_periode;
            $rapor->dibuat_oleh  = $user->id_pengguna;
            $rapor->status_rapor = $status;
            $rapor->dibuat_pada  = now()->format('Y-m-d H:i:s');

            if ($status === 'diajukan') {
                $rapor->diajukan_pada = now()->format('Y-m-d H:i:s');
                $rapor->dibaca_admin_pada = null;
            } elseif ($status === 'diterbitkan') {
                $now = now()->format('Y-m-d H:i:s');
                $rapor->diajukan_pada    = $now;
                $rapor->disetujui_oleh   = $user->id_pengguna;
                $rapor->disetujui_pada   = $now;
                $rapor->diterbitkan_oleh = $user->id_pengguna;
                $rapor->diterbitkan_pada = $now;
                $rapor->dibaca_admin_pada = $now;
            }

            $rapor->penilaian_agama = $request->input('agama', []);
            $rapor->refleksi_guru = $request->input('refleksi_guru');
            $rapor->refleksi_orang_tua = $request->input('refleksi_orang_tua');
            $rapor->kehadiran = $request->input('kehadiran', []);
            $rapor->karakter = $request->input('karakter', []);
            $rapor->tumbuh_kembang = $request->input('tumbuh_kembang', []);
            $rapor->tanggal_rapor = now()->toDateString();
            $rapor->save();

            $judulInput = $request->input('judul', []);
            $narasiInput = $request->input('narasi', []);
            $createdSections = [];

            if ($globalSections !== null) {
                $bodyUrutan = 1;
                foreach ($globalSections['items'] as $section) {
                    if (!in_array($section['type'], ['tambahan', 'lingkup_item'], true)) {
                        continue;
                    }

                    $inputKey = $section['inputKey'];
                    $tipe = $request->input("tipe.$inputKey", 'narasi');
                    $judul = $judulInput[$inputKey] ?? 'Aspek Penilaian';
                    $isi = $narasiInput[$inputKey] ?? '-';
                    $fotos = $tipe === 'dokumentasi'
                        ? array_values(array_filter($request->file("foto.$inputKey", [])))
                        : [];

                    $bagian = BodyRaport::create([
                        'id_rapor' => $rapor->id_rapor,
                        'jenis_bagian' => $tipe,
                        'judul_bagian' => $judul,
                        'isi_narasi' => $tipe === 'tabel' ? ($request->input("tabel.$inputKey") ?: '-') : ($isi ?: '-'),
                        'urutan' => $bodyUrutan++,
                        'lokasi_file' => $fotos ? $fotos[0]->store("rapor/{$rapor->id_rapor}", 'public') : null,
                        'caption' => $tipe === 'dokumentasi'
                            ? $request->input("caption_foto.$inputKey.0", $request->input("caption.$inputKey"))
                            : null,
                    ]);
                    foreach (array_slice($fotos, 1) as $index => $foto) {
                        $bagian->dokumentasi()->create([
                            'lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'),
                            'caption' => $request->input("caption_foto.$inputKey." . ($index + 1), $request->input("caption.$inputKey")),
                        ]);
                    }
                    $createdSections[$section['key']] = $bagian;
                }

                if ($globalSections['available']) {
                    $sectionUrutan = 1;
                    foreach ($globalSections['items'] as $section) {
                        $isBody = in_array($section['type'], ['tambahan', 'lingkup_item'], true);
                        $body = $isBody ? ($createdSections[$section['key']] ?? null) : null;
                        RaporSection::create([
                            'id_rapor' => $rapor->id_rapor,
                            'section_key' => $body ? 'body:' . $body->id_blok : $section['key'],
                            'section_type' => $section['type'],
                            'id_blok' => $body?->id_blok,
                            'urutan' => $sectionUrutan++,
                        ]);
                    }
                }
            } else {
                $urutanList = array_unique(array_merge(array_keys($judulInput), array_keys($narasiInput)));
                $posisiInput = $request->input('posisi', []);
                $posisiMap = [];
                foreach ($urutanList as $fallback => $key) {
                    $posisiMap[$key] = (int) ($posisiInput[$key] ?? $fallback + 1);
                }
                usort($urutanList, fn ($a, $b) => $posisiMap[$a] <=> $posisiMap[$b]);

                foreach ($urutanList as $urutan) {
                    $judul = $judulInput[$urutan] ?? 'Aspek Penilaian';
                    $isi = $narasiInput[$urutan] ?? '-';
                    $fotos = array_values(array_filter($request->file("foto.$urutan", [])));
                    $bagian = BodyRaport::create([
                        'id_rapor' => $rapor->id_rapor,
                        'jenis_bagian' => $request->input("tipe.$urutan", 'narasi'),
                        'judul_bagian' => $judul,
                        'isi_narasi' => $request->input("tipe.$urutan") === 'tabel' ? ($request->input("tabel.$urutan") ?: '-') : ($isi ?: '-'),
                        'urutan' => $posisiMap[$urutan] ?? (int) $urutan,
                        'lokasi_file' => $fotos ? $fotos[0]->store("rapor/{$rapor->id_rapor}", 'public') : null,
                        'caption' => $request->input("caption_foto.$urutan.0", $request->input("caption.$urutan")),
                    ]);
                    foreach (array_slice($fotos, 1) as $index => $foto) {
                        $bagian->dokumentasi()->create([
                            'lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'),
                            'caption' => $request->input("caption_foto.$urutan." . ($index + 1), $request->input("caption.$urutan")),
                        ]);
                    }
                }
            }

            DB::commit();

            $pesan = match ($status) {
                'diajukan'    => 'Rapor berhasil disimpan dan diajukan ke Kepala Sekolah untuk persetujuan.',
                'diterbitkan' => 'Rapor berhasil disetujui dan dipublikasikan ke Wali Murid oleh Kepala Sekolah.',
                default       => 'Rapor berhasil disimpan sebagai draf.',
            };

            return redirect()->route('rapor.index')->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan rapor: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan form edit rapor anak (Bisa oleh Guru maupun Kepala Sekolah).
     */
    public function edit($id)
    {
        $relations = [
            'anak',
            'periode',
            'bagian.dokumentasi' => function ($q) {
                $q->orderBy('id_dokumentasi', 'asc');
            },
            'pembuat',
            'pemeriksa',
            'penyetuju',
        ];
        if (Schema::hasTable('rapor_section')) {
            $relations[] = 'sections';
        }

        $rapor = HeadRaport::with($relations)->findOrFail($id);

        $user = Auth::user();
        if (!$user->isAdmin() && !$this->anakUntukPengguna($user)->contains('id_anak', $rapor->id_anak) && (int) $rapor->dibuat_oleh !== (int) $user->id_pengguna) {
            abort(403, 'Guru hanya dapat mengakses rapor kelompok siswa yang menjadi tanggung jawabnya.');
        }

        if ($user->isAdmin() && $rapor->status_rapor === 'diajukan' && empty($rapor->dibaca_admin_pada)) {
            $rapor->update([
                'dibaca_admin_pada' => now()->format('Y-m-d H:i:s'),
                'diperiksa_oleh' => $user->id_pengguna,
            ]);
            $rapor->refresh();
        } elseif (!$user->isAdmin() && $rapor->status_rapor === 'perlu_revisi' && empty($rapor->dibaca_guru_pada)) {
            $rapor->update([
                'dibaca_guru_pada' => now()->format('Y-m-d H:i:s'),
            ]);
            $rapor->refresh();
        }

        $orderedSections = self::buildOrderedSections($rapor);

        return view('rapor.edit', compact('rapor', 'user', 'orderedSections'));
    }

    private function applyBodyOrders(int $raporId, array $requestedOrders): void
    {
        $bodies = BodyRaport::where('id_rapor', $raporId)->get();
        $orders = [];
        $used = [];

        foreach ($bodies as $body) {
            $order = array_key_exists($body->id_blok, $requestedOrders)
                ? (int) $requestedOrders[$body->id_blok]
                : (int) $body->urutan;
            if ($order < 1 || isset($used[$order])) {
                throw ValidationException::withMessages(['posisi' => 'Urutan bagian rapor harus unik dan positif.']);
            }
            $used[$order] = true;
            $orders[$body->id_blok] = $order;
        }

        if (!$orders) {
            return;
        }

        $maximum = max(array_merge(array_map('intval', array_keys($orders)), array_values($orders), [0]));
        $temporaryBase = $maximum + count($orders) + 1000;
        foreach (array_keys($orders) as $index => $idBlok) {
            BodyRaport::where('id_blok', $idBlok)->where('id_rapor', $raporId)->update([
                'urutan' => $temporaryBase + $index + 1,
            ]);
        }
        foreach ($orders as $idBlok => $order) {
            BodyRaport::where('id_blok', $idBlok)->where('id_rapor', $raporId)->update([
                'urutan' => $order,
            ]);
        }
    }

    private function syncGlobalSectionsUpdate(Request $request, HeadRaport $rapor, array $globalSections, $user): void
    {
        $bodyByKey = [];
        $requestedOrders = [];
        $keptBodyIds = [];

        // Identifikasi semua body_raport lama yang dipertahankan di payload sections
        foreach ($globalSections['items'] as $section) {
            if (!in_array($section['type'], ['tambahan', 'lingkup_item'], true) || $section['is_new']) {
                continue;
            }
            $inputKey = $section['inputKey'];
            if (!$request->boolean("hapus_aspek.$inputKey")) {
                $keptBodyIds[$section['id_blok']] = true;
            }
        }

        // Hapus rapor_section terlebih dahulu agar aman terhadap FK & unique constraint
        if ($globalSections['available']) {
            $rapor->sections()->delete();
        }

        // Hapus body_raport lama yang tidak dipertahankan (dihapus oleh user)
        foreach ($rapor->bagian as $bagian) {
            if (isset($keptBodyIds[$bagian->id_blok])) {
                continue;
            }
            foreach ($bagian->dokumentasi as $dokumentasi) {
                Storage::disk('public')->delete($dokumentasi->lokasi_file);
                $dokumentasi->delete();
            }
            if ($bagian->lokasi_file) {
                Storage::disk('public')->delete($bagian->lokasi_file);
            }
            DB::table('komentar_rapor')->where('id_blok', $bagian->id_blok)->delete();
            DB::table('riwayat_perubahan')->where('id_blok', $bagian->id_blok)->delete();
            $bagian->delete();
        }

        $nextTempOrder = ((int) BodyRaport::where('id_rapor', $rapor->id_rapor)->max('urutan')) + 100;
        $bodySeq = 1;

        foreach ($globalSections['items'] as $section) {
            if (!in_array($section['type'], ['tambahan', 'lingkup_item'], true)) {
                continue;
            }

            $inputKey = $section['inputKey'];
            if ($request->boolean("hapus_aspek.$inputKey")) {
                continue;
            }

            $bagian = $section['is_new']
                ? null
                : $rapor->bagian->firstWhere('id_blok', $section['id_blok']);

            if (!$bagian && !$section['is_new']) {
                throw ValidationException::withMessages(['sections' => 'Body section tidak ditemukan pada rapor.']);
            }

            $tipe = $request->input("tipe.$inputKey", $bagian?->jenis_bagian ?? 'narasi');
            $narasi = $tipe === 'tabel'
                ? ($request->input("tabel.$inputKey", $bagian?->isi_narasi ?? '-') ?: '-')
                : ($request->input("narasi.$inputKey", $bagian?->isi_narasi ?? '-') ?: '-');
            $judul = $request->input("judul.$inputKey", $bagian?->judul_bagian ?? 'Aspek Penilaian');
            $fotos = $tipe === 'dokumentasi'
                ? array_values(array_filter($request->file("foto.$inputKey", [])))
                : [];

            if (!$bagian) {
                $bagian = BodyRaport::create([
                    'id_rapor' => $rapor->id_rapor,
                    'jenis_bagian' => $tipe,
                    'judul_bagian' => $judul,
                    'isi_narasi' => $narasi,
                    'urutan' => $nextTempOrder++,
                    'lokasi_file' => $fotos ? $fotos[0]->store("rapor/{$rapor->id_rapor}", 'public') : null,
                    'caption' => $tipe === 'dokumentasi'
                        ? $request->input("caption_foto.$inputKey.0", $request->input("caption.$inputKey"))
                        : null,
                ]);
                foreach (array_slice($fotos, 1) as $index => $foto) {
                    $bagian->dokumentasi()->create([
                        'lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'),
                        'caption' => $request->input("caption_foto.$inputKey." . ($index + 1), $request->input("caption.$inputKey")),
                    ]);
                }
            } else {
                $berubah = $narasi !== $bagian->isi_narasi
                    || $judul !== $bagian->judul_bagian
                    || $tipe !== $bagian->jenis_bagian;

                if ($berubah) {
                    RiwayatPerubahan::create([
                        'id_rapor'        => $rapor->id_rapor,
                        'id_blok'         => $bagian->id_blok,
                        'id_pengguna'     => $user->id_pengguna,
                        'isi_sebelum'     => $bagian->isi_narasi,
                        'isi_sesudah'     => $narasi,
                        'waktu_perubahan' => now()->format('Y-m-d H:i:s'),
                    ]);
                }

                $bagian->jenis_bagian = $tipe;
                $bagian->judul_bagian = $judul;
                $bagian->isi_narasi = $narasi;

                if ($tipe !== 'dokumentasi') {
                    if ($bagian->lokasi_file) {
                        Storage::disk('public')->delete($bagian->lokasi_file);
                    }
                    $bagian->lokasi_file = null;
                    $bagian->caption = null;
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        Storage::disk('public')->delete($dokumentasi->lokasi_file);
                        $dokumentasi->delete();
                    }
                } elseif ($fotos) {
                    if ($bagian->lokasi_file) {
                        Storage::disk('public')->delete($bagian->lokasi_file);
                    }
                    $bagian->lokasi_file = $fotos[0]->store("rapor/{$rapor->id_rapor}", 'public');
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        Storage::disk('public')->delete($dokumentasi->lokasi_file);
                        $dokumentasi->delete();
                    }
                    foreach (array_slice($fotos, 1) as $index => $foto) {
                        $bagian->dokumentasi()->create([
                            'lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'),
                            'caption' => $request->input("caption_foto.$inputKey." . ($index + 1), $request->input("caption.$inputKey")),
                        ]);
                    }
                    $bagian->caption = $request->input("caption_foto.$inputKey.0", $request->input("caption.$inputKey"));
                } elseif ($request->boolean("hapus_foto.$inputKey")) {
                    if ($bagian->lokasi_file) {
                        Storage::disk('public')->delete($bagian->lokasi_file);
                    }
                    $bagian->lokasi_file = null;
                    $bagian->caption = null;
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        Storage::disk('public')->delete($dokumentasi->lokasi_file);
                        $dokumentasi->delete();
                    }
                } else {
                    $cropUtama = $request->file("foto_crop_utama.$inputKey");
                    if ($cropUtama) {
                        if ($bagian->lokasi_file) {
                            Storage::disk('public')->delete($bagian->lokasi_file);
                        }
                        $bagian->lokasi_file = $cropUtama->store("rapor/{$rapor->id_rapor}", 'public');
                    }
                    if ($request->has("caption_utama.$inputKey")) {
                        $bagian->caption = $request->input("caption_utama.$inputKey");
                    } elseif ($request->has("caption_foto.$inputKey.0") || $request->has("caption.$inputKey")) {
                        $bagian->caption = $request->input("caption_foto.$inputKey.0", $request->input("caption.$inputKey", $bagian->caption));
                    }
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        $changedDok = false;
                        $cropDok = $request->file("foto_crop_dok.{$dokumentasi->id_dokumentasi}");
                        if ($cropDok) {
                            Storage::disk('public')->delete($dokumentasi->lokasi_file);
                            $dokumentasi->lokasi_file = $cropDok->store("rapor/{$rapor->id_rapor}", 'public');
                            $changedDok = true;
                        }
                        if ($request->has("caption_dok.{$dokumentasi->id_dokumentasi}")) {
                            $dokumentasi->caption = $request->input("caption_dok.{$dokumentasi->id_dokumentasi}");
                            $changedDok = true;
                        }
                        if ($changedDok) {
                            $dokumentasi->save();
                        }
                    }
                }

                $bagian->save();
            }

            $bodyByKey[$section['key']] = $bagian;
            $requestedOrders[$bagian->id_blok] = $bodySeq++;
        }

        $this->applyBodyOrders($rapor->id_rapor, $requestedOrders);

        if (!$globalSections['available']) {
            return;
        }

        $sectionUrutan = 1;
        foreach ($globalSections['items'] as $section) {
            $isBody = in_array($section['type'], ['tambahan', 'lingkup_item'], true);
            $bagian = $isBody ? ($bodyByKey[$section['key']] ?? null) : null;
            if ($isBody && !$bagian) {
                continue;
            }
            RaporSection::create([
                'id_rapor' => $rapor->id_rapor,
                'section_key' => $bagian ? 'body:' . $bagian->id_blok : $section['key'],
                'section_type' => $section['type'],
                'id_blok' => $bagian?->id_blok,
                'urutan' => $sectionUrutan++,
            ]);
        }
    }

    /**
     * Update isi rapor (Guru & Kepala Sekolah).
     */
    public function update(Request $request, $id)
    {
        $rapor = HeadRaport::with('bagian.dokumentasi')->findOrFail($id);
        $user = Auth::user();
        if (!$user->isAdmin() && !$this->anakUntukPengguna($user)->contains('id_anak', $rapor->id_anak)) {
            abort(403, 'Guru hanya dapat mengakses rapor kelompok siswa yang menjadi tanggung jawabnya.');
        }

        $request->validate([
            'aksi'     => 'required|in:draf,ajukan,terbitkan,revisi',
            'bagian_revisi' => 'nullable|string|max:150',
            'catatan_revisi' => 'required_if:aksi,revisi|nullable|string|max:2000',
            'narasi'   => 'nullable|array',
            'narasi.*' => 'nullable|string',
            'judul'    => 'nullable|array',
            'judul.*' => 'required|string|max:150',
            'foto' => 'nullable|array',
            'foto.*' => 'nullable|array',
            'foto.*.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'foto_crop_utama' => 'nullable|array',
            'foto_crop_utama.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'foto_crop_dok' => 'nullable|array',
            'foto_crop_dok.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'caption' => 'nullable|array',
            'caption.*' => 'nullable|string|max:255',
            'caption_foto' => 'nullable|array',
            'caption_foto.*' => 'nullable|array',
            'caption_foto.*.*' => 'nullable|string|max:255',
            'caption_utama' => 'nullable|array',
            'caption_utama.*' => 'nullable|string|max:255',
            'caption_dok' => 'nullable|array',
            'caption_dok.*' => 'nullable|string|max:255',
            'tipe' => 'nullable|array',
            'tipe.*' => 'nullable|in:narasi,dokumentasi,tabel',
            'tabel' => 'nullable|array',
            'tabel.*' => 'nullable|string|max:20000',
            'posisi' => 'nullable|array',
            'posisi.*' => 'nullable|integer|min:1|distinct',
            'hapus_foto.*' => 'nullable|boolean',
            'hapus_aspek.*' => 'nullable|boolean',
            'agama' => 'nullable|array',
            'agama.*.kelompok' => 'nullable|string|max:100',
            'agama.*.item' => 'required|string|max:150',
            'agama.*.nilai' => 'nullable|in:Mumtaz,Jayyid Jiddan,Jayyid,Maqbul',
            'karakter' => 'nullable|array',
            'karakter.*.item' => 'required|string|max:150',
            'karakter.*.nilai' => 'nullable|in:MM,C,M',
            'tumbuh_kembang' => 'nullable|array',
            'tumbuh_kembang.*.item' => 'required|string|max:100',
            'tumbuh_kembang.*.nilai' => 'nullable|in:Baik,Cukup,Kurang',
            'refleksi_guru' => 'nullable|string',
            'refleksi_orang_tua' => 'nullable|string',
            'kehadiran' => 'nullable|array',
            'kehadiran.*' => 'nullable|integer|min:0',
        ], [
            'catatan_revisi.required_if' => 'Catatan revisi wajib diisi agar guru mengetahui bagian yang perlu diperbaiki.',
            'catatan_revisi.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        // Optional: legacy requests without sections[] keep existing storage flow.
        $globalSections = $this->normalizeSections($request, (int) $rapor->id_rapor);

        // Keamanan: Guru DILARANG menyetujui atau menerbitkan rapor
        if (in_array($request->aksi, ['terbitkan']) && !$user->isAdmin()) {
            abort(403, 'Akses Ditolak: Hanya Kepala Sekolah yang berwenang menyetujui dan menerbitkan (publish) rapor.');
        }

        DB::beginTransaction();
        try {
            if ($globalSections !== null) {
                $this->syncGlobalSectionsUpdate($request, $rapor, $globalSections, $user);
            } else {
            // Bebaskan seluruh posisi sebelum legacy update satu per satu.
            $legacyOrders = [];
            foreach ($rapor->bagian as $legacyBagian) {
                if ($request->boolean("hapus_aspek.{$legacyBagian->urutan}")) {
                    continue;
                }
                $legacyOrders[$legacyBagian->id_blok] = (int) $request->input("posisi.{$legacyBagian->urutan}", $legacyBagian->urutan);
            }
            $this->applyBodyOrders($rapor->id_rapor, $legacyOrders);

            // Update narasi pada setiap blok dan catat riwayat perubahan jika diedit
            $urutanTerpakai = [];
            foreach ($rapor->bagian as $bagian) {
                $urutan = $bagian->urutan;
                $urutanTerpakai[] = (int) $urutan;
                if ($request->boolean("hapus_aspek.$urutan")) {
                     foreach ($bagian->dokumentasi as $dokumentasi) {
                         Storage::disk('public')->delete($dokumentasi->lokasi_file);
                     }
                     if ($bagian->lokasi_file) {
                         Storage::disk('public')->delete($bagian->lokasi_file);
                     }
                    DB::table('komentar_rapor')->where('id_blok', $bagian->id_blok)->delete();
                    DB::table('riwayat_perubahan')->where('id_blok', $bagian->id_blok)->delete();
                    $bagian->delete();
                    continue;
                }
                $posisiBaru = (int) $request->input("posisi.$urutan", $bagian->urutan);
                $tipeBaru = $request->input("tipe.$urutan", $bagian->jenis_bagian);
                $narasiBaru = $tipeBaru === 'tabel' ? ($request->input("tabel.$urutan", $bagian->isi_narasi) ?: '-') : ($request->narasi[$urutan] ?? $bagian->isi_narasi);
                $judulBaru = $request->input("judul.$urutan", $bagian->judul_bagian);
                $fotosBaru = array_values(array_filter($request->file("foto.$urutan", [])));
                $fotoBaru = $fotosBaru[0] ?? null;
                $hapusFoto = $request->boolean("hapus_foto.$urutan");

                if ($narasiBaru !== $bagian->isi_narasi || $judulBaru !== $bagian->judul_bagian || $tipeBaru !== $bagian->jenis_bagian || $posisiBaru !== (int) $bagian->urutan) {
                    RiwayatPerubahan::create([
                        'id_rapor'        => $rapor->id_rapor,
                        'id_blok'         => $bagian->id_blok,
                        'id_pengguna'     => $user->id_pengguna,
                        'isi_sebelum'     => $bagian->isi_narasi,
                        'isi_sesudah'     => $narasiBaru,
                        'waktu_perubahan' => now()->format('Y-m-d H:i:s'),
                    ]);

                    $bagian->isi_narasi = $narasiBaru ?: '-';
                     $bagian->jenis_bagian = $tipeBaru;
                    $bagian->judul_bagian = $judulBaru;
                    $bagian->urutan = $posisiBaru;
                }

                if ($fotoBaru) {
                    $bagian->lokasi_file = $fotoBaru->store("rapor/{$rapor->id_rapor}", 'public');
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        Storage::disk('public')->delete($dokumentasi->lokasi_file);
                        $dokumentasi->delete();
                    }
                    foreach (array_slice($fotosBaru, 1) as $index => $foto) {
                        $bagian->dokumentasi()->create([
                            'lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'),
                            'caption' => $request->input("caption_foto.$urutan." . ($index + 1), $request->input("caption.$urutan")),
                        ]);
                    }
                } elseif ($hapusFoto) {
                    $bagian->lokasi_file = null;
                    $bagian->caption = null;
                    foreach ($bagian->dokumentasi as $dokumentasi) {
                        Storage::disk('public')->delete($dokumentasi->lokasi_file);
                        $dokumentasi->delete();
                    }
                }
                if ($fotoBaru || !$hapusFoto) {
                    $bagian->caption = $request->input("caption_foto.$urutan.0", $request->input("caption.$urutan", $bagian->caption));
                }
                $bagian->save();
            }

            foreach (array_keys($request->input('judul', [])) as $urutan) {
                $urutan = (int) $urutan;
                if (in_array($urutan, $urutanTerpakai, true) || $request->boolean("hapus_aspek.$urutan")) {
                    continue;
                }
                $fotos = array_values(array_filter($request->file("foto.$urutan", [])));
                BodyRaport::create([
                    'id_rapor' => $rapor->id_rapor,
                    'jenis_bagian' => $request->input("tipe.$urutan", 'narasi'),
                    'judul_bagian' => $request->input("judul.$urutan"),
                    'isi_narasi' => $request->input("tipe.$urutan") === 'tabel' ? ($request->input("tabel.$urutan") ?: '-') : ($request->input("narasi.$urutan", '-') ?: '-'),
                    'urutan' => $urutan,
                    'lokasi_file' => $fotos ? $fotos[0]->store("rapor/{$rapor->id_rapor}", 'public') : null,
                    'caption' => $request->input("caption_foto.$urutan.0", $request->input("caption.$urutan")),
                ]);
                $bagianBaru = BodyRaport::where('id_rapor', $rapor->id_rapor)->where('urutan', $urutan)->first();
                foreach (array_slice($fotos, 1) as $index => $foto) {
                    $bagianBaru->dokumentasi()->create(['lokasi_file' => $foto->store("rapor/{$rapor->id_rapor}", 'public'), 'caption' => $request->input("caption_foto.$urutan." . ($index + 1))]);
                }
            }
            }

            if ($globalSections !== null) {
                $activeStandardKeys = collect($globalSections['items'])
                    ->where('type', 'standar')
                    ->pluck('key')
                    ->all();

                $rapor->penilaian_agama = in_array('agama', $activeStandardKeys, true)
                    ? $request->input('agama', [])
                    : [];
                $rapor->karakter = in_array('karakter', $activeStandardKeys, true)
                    ? $request->input('karakter', [])
                    : [];
                $rapor->tumbuh_kembang = in_array('tumbuh', $activeStandardKeys, true)
                    ? $request->input('tumbuh_kembang', [])
                    : [];
                $rapor->refleksi_guru = in_array('refleksi-guru', $activeStandardKeys, true)
                    ? $request->input('refleksi_guru')
                    : null;
                $rapor->refleksi_orang_tua = in_array('refleksi-orang-tua', $activeStandardKeys, true)
                    ? $request->input('refleksi_orang_tua')
                    : null;
                $rapor->kehadiran = in_array('kehadiran', $activeStandardKeys, true)
                    ? $request->input('kehadiran', [])
                    : [];
            } else {
                $rapor->penilaian_agama = $request->input('agama', $rapor->penilaian_agama ?? []);
                $rapor->refleksi_guru = $request->input('refleksi_guru', $rapor->refleksi_guru);
                $rapor->refleksi_orang_tua = $request->input('refleksi_orang_tua', $rapor->refleksi_orang_tua);
                $rapor->kehadiran = $request->input('kehadiran', $rapor->kehadiran ?? []);
                $rapor->karakter = $request->input('karakter', $rapor->karakter ?? []);
                $rapor->tumbuh_kembang = $request->input('tumbuh_kembang', $rapor->tumbuh_kembang ?? []);
            }

            // Atur status berdasarkan aksi yang dipilih
            $statusSebelumnya = $rapor->status_rapor;
            $now = now()->format('Y-m-d H:i:s');

            if ($request->aksi === 'terbitkan' && $user->isAdmin()) {
                // Kepala Sekolah menyetujui & menerbitkan rapor
                $rapor->status_rapor    = 'diterbitkan';
                $rapor->diperiksa_oleh  = $user->id_pengguna;
                $rapor->disetujui_oleh  = $user->id_pengguna;
                $rapor->disetujui_pada  = $now;
                $rapor->diterbitkan_oleh = $user->id_pengguna;
                $rapor->diterbitkan_pada = $now;
                $rapor->dibaca_admin_pada = $now;
                $pesan = 'Rapor anak berhasil disetujui & dipublikasikan oleh Kepala Sekolah! Sekarang wali murid dapat melihat rapor ini.';
            } elseif ($request->aksi === 'revisi' && $user->isAdmin()) {
                // Kepala Sekolah meminta guru melakukan revisi beserta catatan
                $bagianRevisi = trim((string) $request->input('bagian_revisi')) ?: 'Keseluruhan Rapor';
                $catatanRevisi = trim((string) $request->input('catatan_revisi'));

                $rapor->status_rapor = 'perlu_revisi';
                $rapor->diperiksa_oleh = $user->id_pengguna;
                $rapor->bagian_revisi = $bagianRevisi;
                $rapor->catatan_revisi = $catatanRevisi;
                $rapor->revisi_pada = $now;
                $rapor->dibaca_admin_pada = $now;
                $rapor->dibaca_guru_pada = null;

                RiwayatPerubahan::create([
                    'id_rapor' => $rapor->id_rapor,
                    'id_blok' => null,
                    'id_pengguna' => $user->id_pengguna,
                    'isi_sebelum' => 'Status: ' . $statusSebelumnya,
                    'isi_sesudah' => 'Diminta revisi (' . $bagianRevisi . '): ' . $catatanRevisi,
                    'waktu_perubahan' => $now,
                ]);

                $pesan = 'Permintaan revisi beserta catatan telah dikirim kepada guru pengampu.';
            } elseif ($request->aksi === 'ajukan') {
                // Guru / Kepsek mengajukan (atau mengajukan ulang) rapor
                $rapor->status_rapor   = 'diajukan';
                $rapor->diajukan_pada  = $now;
                $rapor->dibaca_admin_pada = null;
                if (!$user->isAdmin()) {
                    $rapor->dibaca_guru_pada = $now;
                }

                if ($statusSebelumnya === 'perlu_revisi') {
                    RiwayatPerubahan::create([
                        'id_rapor' => $rapor->id_rapor,
                        'id_blok' => null,
                        'id_pengguna' => $user->id_pengguna,
                        'isi_sebelum' => 'Status: perlu_revisi',
                        'isi_sesudah' => 'Guru mengajukan ulang rapor setelah melakukan revisi.',
                        'waktu_perubahan' => $now,
                    ]);
                    $pesan = 'Revisi rapor berhasil diajukan ulang kepada Kepala Sekolah untuk diperiksa kembali.';
                } else {
                    $pesan = 'Rapor berhasil diajukan kepada Kepala Sekolah untuk proses pemeriksaan dan persetujuan.';
                }
            } else {
                // Tombol Simpan Draf mengembalikan status ke draf.
                if ($request->aksi === 'draf') {
                    $rapor->status_rapor = 'draf';
                    $pesan = 'Rapor berhasil disimpan sebagai draf.';
                } elseif ($rapor->status_rapor === 'perlu_revisi' && !$user->isAdmin()) {
                    // Jika guru mengedit draf revisi
                    $pesan = 'Perubahan draf berhasil disimpan. Silakan klik "Ajukan Ulang ke Kepala Sekolah" jika revisi telah selesai.';
                } else {
                    $pesan = 'Perubahan isi rapor berhasil disimpan.';
                }
            }

            $rapor->save();
            DB::commit();

            return redirect()->route('rapor.index')->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui rapor: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail atau cetak rapor anak.
     */
    public function show($id)
    {
        $relations = [
            'anak.wali',
            'periode',
            'bagian' => function ($q) {
                $q->with(['dokumentasi' => function ($dq) {
                    $dq->orderBy('id_dokumentasi', 'asc');
                }])->orderBy('urutan', 'asc');
            },
            'pembuat',
            'penyetuju',
            'riwayatPerubahan.pengguna',
        ];
        if (Schema::hasTable('rapor_section')) {
            $relations[] = 'sections';
        }

        $rapor = HeadRaport::with($relations)->findOrFail($id);

        $user = Auth::user();
        if ($user->isGuru() && !$user->isAdmin() && !$this->anakUntukPengguna($user)->contains('id_anak', $rapor->id_anak)) {
            abort(403, 'Guru hanya dapat melihat rapor kelompok siswa yang menjadi tanggung jawabnya.');
        }

        // Validasi untuk Wali Murid:
        // 1. Rapor HARUS berstatus 'diterbitkan'
        // 2. Anak tersebut HARUS anak dari wali murid yang sedang login
        if ($user->isWali()) {
            if ($rapor->status_rapor !== 'diterbitkan') {
                abort(403, 'Rapor ini masih dalam tahap pemeriksaan sekolah dan belum dipublikasikan oleh Kepala Sekolah.');
            }

            $isMyChild = $user->anak()->where('anak.id_anak', $rapor->id_anak)->exists();
            if (!$isMyChild) {
                abort(403, 'Akses Ditolak: Anda hanya berhak melihat rapor buah hati Anda sendiri.');
            }
        }

        if ($user->isAdmin() && $rapor->status_rapor === 'diajukan' && empty($rapor->dibaca_admin_pada)) {
            $rapor->update([
                'dibaca_admin_pada' => now()->format('Y-m-d H:i:s'),
                'diperiksa_oleh' => $user->id_pengguna,
            ]);
            $rapor->refresh();
        } elseif ($user->isGuru() && !$user->isAdmin() && $rapor->status_rapor === 'perlu_revisi' && empty($rapor->dibaca_guru_pada)) {
            $rapor->update([
                'dibaca_guru_pada' => now()->format('Y-m-d H:i:s'),
            ]);
            $rapor->refresh();
        }

        $orderedSections = self::buildOrderedSections($rapor);

        return view('rapor.show', compact('rapor', 'user', 'orderedSections'));
    }

    /**
     * Hapus rapor beserta seluruh data terkait dan file dokumentasi dari database & storage.
     */
    public function destroy($id)
    {
        $rapor = HeadRaport::with(['anak', 'bagian.dokumentasi'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$this->anakUntukPengguna($user)->contains('id_anak', $rapor->id_anak)) {
            abort(403, 'Guru hanya dapat menghapus rapor kelompok siswa yang menjadi tanggung jawabnya.');
        }

        if (!$user->isAdmin() && $rapor->status_rapor === 'diterbitkan') {
            return back()->with('error', 'Rapor yang sudah diterbitkan hanya dapat dihapus oleh Kepala Sekolah / Admin.');
        }

        DB::transaction(function () use ($rapor) {
            foreach ($rapor->bagian as $bagian) {
                if ($bagian->lokasi_file) {
                    Storage::disk('public')->delete($bagian->lokasi_file);
                }
                foreach ($bagian->dokumentasi as $dok) {
                    Storage::disk('public')->delete($dok->lokasi_file);
                }
            }
            Storage::disk('public')->deleteDirectory("rapor/{$rapor->id_rapor}");

            $blokIds = $rapor->bagian->pluck('id_blok');

            if ($blokIds->isNotEmpty()) {
                DB::table('komentar_rapor')->whereIn('id_blok', $blokIds)->delete();
                if (Schema::hasTable('dokumentasi_raport')) {
                    DB::table('dokumentasi_raport')->whereIn('id_blok', $blokIds)->delete();
                }
            }

            if (Schema::hasTable('rapor_section')) {
                DB::table('rapor_section')->where('id_rapor', $rapor->id_rapor)->delete();
            }

            DB::table('riwayat_perubahan')->where('id_rapor', $rapor->id_rapor)->delete();
            DB::table('body_raport')->where('id_rapor', $rapor->id_rapor)->delete();
            $rapor->delete();
        });

        return redirect()->route('rapor.index')->with('success', 'Rapor berhasil dihapus permanen dari database.');
    }
}
