<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\BodyRaport;
use App\Models\HeadRaport;
use App\Models\PeriodeRapor;
use App\Models\RiwayatPerubahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        $query = HeadRaport::with(['anak', 'periode', 'pembuat', 'penyetuju'])
            ->latest('id_rapor');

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
        $anaks = Anak::orderBy('nama_anak', 'asc')->get();
        $periodes = PeriodeRapor::orderBy('id_periode', 'asc')->get();
        $selectedAnak = $request->query('anak');

        return view('rapor.create', compact('anaks', 'periodes', 'selectedAnak'));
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
            'foto.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'caption.*'  => 'nullable|string|max:255',
            'tipe'       => 'nullable|array',
            'tipe.*'     => 'nullable|in:narasi,dokumentasi,tabel',
            'tabel'      => 'nullable|array',
            'tabel.*'    => 'nullable|string|max:5000',
            'agama' => 'nullable|array',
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
        ]);

        $user = Auth::user();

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
            } elseif ($status === 'diterbitkan') {
                $rapor->diajukan_pada    = now()->format('Y-m-d H:i:s');
                $rapor->disetujui_oleh   = $user->id_pengguna;
                $rapor->disetujui_pada   = now()->format('Y-m-d H:i:s');
                $rapor->diterbitkan_oleh = $user->id_pengguna;
                $rapor->diterbitkan_pada = now()->format('Y-m-d H:i:s');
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
            $urutanList = array_unique(array_merge(array_keys($judulInput), array_keys($narasiInput)));

            foreach ($urutanList as $urutan) {
                $judul = $judulInput[$urutan] ?? 'Aspek Penilaian';
                $isi = $narasiInput[$urutan] ?? '-';
                $foto = $request->file("foto.$urutan");
                BodyRaport::create([
                    'id_rapor' => $rapor->id_rapor,
                    'jenis_bagian' => $request->input("tipe.$urutan", 'narasi'),
                    'judul_bagian' => $judul,
                    'isi_narasi' => $request->input("tipe.$urutan") === 'tabel' ? ($request->input("tabel.$urutan") ?: '-') : ($isi ?: '-'),
                    'urutan' => (int) $urutan,
                    'lokasi_file' => $foto ? $foto->store("rapor/{$rapor->id_rapor}", 'public') : null,
                    'caption' => $request->input("caption.$urutan"),
                ]);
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
        $rapor = HeadRaport::with(['anak', 'periode', 'bagian' => function ($q) {
            $q->orderBy('urutan', 'asc');
        }, 'pembuat', 'penyetuju'])->findOrFail($id);

        $user = Auth::user();

        return view('rapor.edit', compact('rapor', 'user'));
    }

    /**
     * Update isi rapor (Guru & Kepala Sekolah).
     */
    public function update(Request $request, $id)
    {
        $rapor = HeadRaport::with('bagian')->findOrFail($id);
        $user = Auth::user();

        $request->validate([
            'aksi'     => 'required|in:draf,ajukan,terbitkan,revisi',
            'narasi'   => 'nullable|array',
            'narasi.*' => 'nullable|string',
            'judul'    => 'nullable|array',
            'judul.*' => 'required|string|max:150',
            'foto.*'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'caption.*' => 'nullable|string|max:255',
            'tipe' => 'nullable|array',
            'tipe.*' => 'nullable|in:narasi,dokumentasi,tabel',
            'tabel' => 'nullable|array',
            'tabel.*' => 'nullable|string|max:5000',
            'hapus_foto.*' => 'nullable|boolean',
            'hapus_aspek.*' => 'nullable|boolean',
            'agama' => 'nullable|array',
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
        ]);

        // Keamanan: Guru DILARANG menyetujui atau menerbitkan rapor
        if (in_array($request->aksi, ['terbitkan']) && !$user->isAdmin()) {
            abort(403, 'Akses Ditolak: Hanya Kepala Sekolah yang berwenang menyetujui dan menerbitkan (publish) rapor.');
        }

        DB::beginTransaction();
        try {
            // Update narasi pada setiap blok dan catat riwayat perubahan jika diedit
            $urutanTerpakai = [];
            foreach ($rapor->bagian as $bagian) {
                $urutan = $bagian->urutan;
                $urutanTerpakai[] = (int) $urutan;
                if ($request->boolean("hapus_aspek.$urutan")) {
                    DB::table('komentar_rapor')->where('id_blok', $bagian->id_blok)->delete();
                    DB::table('riwayat_perubahan')->where('id_blok', $bagian->id_blok)->delete();
                    $bagian->delete();
                    continue;
                }
                $narasiBaru = $request->narasi[$urutan] ?? $bagian->isi_narasi;
                $judulBaru = $request->input("judul.$urutan", $bagian->judul_bagian);
                $fotoBaru = $request->file("foto.$urutan");
                $hapusFoto = $request->boolean("hapus_foto.$urutan");

                if ($narasiBaru !== $bagian->isi_narasi || $judulBaru !== $bagian->judul_bagian) {
                    RiwayatPerubahan::create([
                        'id_rapor'        => $rapor->id_rapor,
                        'id_blok'         => $bagian->id_blok,
                        'id_pengguna'     => $user->id_pengguna,
                        'isi_sebelum'     => $bagian->isi_narasi,
                        'isi_sesudah'     => $narasiBaru,
                        'waktu_perubahan' => now()->format('Y-m-d H:i:s'),
                    ]);

                    $bagian->isi_narasi = $narasiBaru ?: '-';
                    $bagian->judul_bagian = $judulBaru;
                }

                if ($fotoBaru) {
                    $bagian->lokasi_file = $fotoBaru->store("rapor/{$rapor->id_rapor}", 'public');
                } elseif ($hapusFoto) {
                    $bagian->lokasi_file = null;
                    $bagian->caption = null;
                }
                if ($fotoBaru || !$hapusFoto) {
                    $bagian->caption = $request->input("caption.$urutan", $bagian->caption);
                }
                $bagian->save();
            }

            foreach (array_keys($request->input('judul', [])) as $urutan) {
                $urutan = (int) $urutan;
                if (in_array($urutan, $urutanTerpakai, true) || $request->boolean("hapus_aspek.$urutan")) {
                    continue;
                }
                $foto = $request->file("foto.$urutan");
                BodyRaport::create([
                    'id_rapor' => $rapor->id_rapor,
                    'jenis_bagian' => 'narasi',
                    'judul_bagian' => $request->input("judul.$urutan"),
                    'isi_narasi' => $request->input("narasi.$urutan", '-') ?: '-',
                    'urutan' => $urutan,
                    'lokasi_file' => $foto ? $foto->store("rapor/{$rapor->id_rapor}", 'public') : null,
                    'caption' => $request->input("caption.$urutan"),
                ]);
            }

            $rapor->penilaian_agama = $request->input('agama', $rapor->penilaian_agama ?? []);
            $rapor->refleksi_guru = $request->input('refleksi_guru', $rapor->refleksi_guru);
            $rapor->refleksi_orang_tua = $request->input('refleksi_orang_tua', $rapor->refleksi_orang_tua);
            $rapor->kehadiran = $request->input('kehadiran', $rapor->kehadiran ?? []);
            $rapor->karakter = $request->input('karakter', $rapor->karakter ?? []);
            $rapor->tumbuh_kembang = $request->input('tumbuh_kembang', $rapor->tumbuh_kembang ?? []);

            // Atur status berdasarkan aksi yang dipilih
            if ($request->aksi === 'terbitkan' && $user->isAdmin()) {
                // Kepala Sekolah menyetujui & menerbitkan rapor
                $rapor->status_rapor    = 'diterbitkan';
                $rapor->disetujui_oleh  = $user->id_pengguna;
                $rapor->disetujui_pada  = now()->format('Y-m-d H:i:s');
                $rapor->diterbitkan_oleh = $user->id_pengguna;
                $rapor->diterbitkan_pada = now()->format('Y-m-d H:i:s');
                $pesan = 'Rapor anak berhasil disetujui & dipublikasikan oleh Kepala Sekolah! Sekarang wali murid dapat melihat rapor ini.';
            } elseif ($request->aksi === 'revisi' && $user->isAdmin()) {
                // Kepala Sekolah meminta guru melakukan revisi
                $rapor->status_rapor = 'perlu_revisi';
                $pesan = 'Status rapor diubah menjadi "Perlu Revisi" dan dikembalikan kepada guru pengampu.';
            } elseif ($request->aksi === 'ajukan') {
                // Guru / Kepsek mengajukan rapor
                $rapor->status_rapor   = 'diajukan';
                $rapor->diajukan_pada = now()->format('Y-m-d H:i:s');
                $pesan = 'Rapor berhasil diajukan kepada Kepala Sekolah untuk proses pemeriksaan dan persetujuan.';
            } else {
                // Tombol Simpan Draf mengembalikan status ke draf.
                if ($request->aksi === 'draf') {
                    $rapor->status_rapor = 'draf';
                    $pesan = 'Rapor berhasil disimpan sebagai draf.';
                } elseif ($rapor->status_rapor === 'perlu_revisi' && !$user->isAdmin()) {
                    // Jika guru mengedit draf revisi
                    $pesan = 'Perubahan draf berhasil disimpan. Silakan klik "Ajukan ke Kepala Sekolah" jika revisi telah selesai.';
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
        $rapor = HeadRaport::with([
            'anak.wali',
            'periode',
            'bagian' => function ($q) {
                $q->orderBy('urutan', 'asc');
            },
            'pembuat',
            'penyetuju',
            'riwayatPerubahan.pengguna'
        ])->findOrFail($id);

        $user = Auth::user();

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

        return view('rapor.show', compact('rapor', 'user'));
    }
}
