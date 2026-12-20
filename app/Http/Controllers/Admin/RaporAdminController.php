<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeadRaport;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class RaporAdminController extends Controller
{
    private function getAdminId(): int
    {
        return auth()->id() ?? Pengguna::where('peran', 'admin')->value('id_pengguna') ?? 1;
    }

    public function index(Request $request)
    {
        $query = HeadRaport::with(['anak', 'periode', 'pembuat', 'pemeriksa'])
            ->orderByRaw("CASE WHEN status_rapor = 'diajukan' AND dibaca_admin_pada IS NULL THEN 0 ELSE 1 END")
            ->orderByDesc(DB::raw("COALESCE(diajukan_pada, revisi_pada, dibuat_pada)"))
            ->orderByDesc('id_rapor');

        if ($request->filled('status')) {
            $query->where('status_rapor', $request->status);
        }

        $raporList = $query->get();
        $totalSemua = HeadRaport::count();
        $jumlahBelumDibuka = HeadRaport::where('status_rapor', 'diajukan')
            ->whereNull('dibaca_admin_pada')
            ->count();

        return view('admin.rapor.index', compact('raporList', 'totalSemua', 'jumlahBelumDibuka'));
    }

    public function show($id_rapor)
    {
        $relations = [
            'anak',
            'periode',
            'pembuat',
            'pemeriksa',
            'penyetuju',
            'penerbit',
            'blok' => function ($q) {
                $q->with('dokumentasi')->orderBy('urutan');
            },
            'blok.komentar.pengguna',
            'riwayat' => function ($q) {
                $q->with('pengguna')->orderByDesc('waktu_perubahan')->orderByDesc('id_riwayat');
            },
        ];
        if (Schema::hasTable('rapor_section')) {
            $relations[] = 'sections';
        }

        $rapor = HeadRaport::with($relations)->findOrFail($id_rapor);

        if ($rapor->status_rapor === 'diajukan' && empty($rapor->dibaca_admin_pada)) {
            $rapor->update([
                'dibaca_admin_pada' => now()->format('Y-m-d H:i:s'),
                'diperiksa_oleh' => $this->getAdminId(),
            ]);
            $rapor->refresh();
        }

        return view('admin.rapor.show', compact('rapor'));
    }

    public function setujui($id_rapor)
    {
        $rapor = HeadRaport::findOrFail($id_rapor);

        if ($rapor->status_rapor !== 'diajukan') {
            return back()->with('error', 'Hanya rapor berstatus "diajukan" yang dapat disetujui.');
        }

        $now = now()->format('Y-m-d H:i:s');
        $rapor->update([
            'status_rapor' => 'disetujui',
            'diperiksa_oleh' => $this->getAdminId(),
            'disetujui_oleh' => $this->getAdminId(),
            'disetujui_pada' => $now,
            'dibaca_admin_pada' => $now,
        ]);

        return back()->with('success', 'Rapor telah disetujui oleh Kepala Sekolah / Admin.');
    }

    public function mintaRevisi(Request $request, $id_rapor)
    {
        $request->validate([
            'bagian_revisi' => 'nullable|string|max:150',
            'catatan_revisi' => 'required|string|max:2000',
        ], [
            'catatan_revisi.required' => 'Catatan revisi wajib diisi agar guru mengetahui bagian yang perlu diperbaiki.',
            'catatan_revisi.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        $rapor = HeadRaport::findOrFail($id_rapor);

        if (!in_array($rapor->status_rapor, ['diajukan', 'disetujui', 'perlu_revisi'], true)) {
            return back()->with('error', 'Hanya rapor yang diajukan atau disetujui yang dapat diminta revisi.');
        }

        $bagian = trim((string) $request->input('bagian_revisi')) ?: 'Keseluruhan Rapor';
        $catatan = trim((string) $request->input('catatan_revisi'));
        $adminId = $this->getAdminId();
        $now = now()->format('Y-m-d H:i:s');

        DB::transaction(function () use ($rapor, $bagian, $catatan, $adminId, $now) {
            $statusLama = $rapor->status_rapor;

            $rapor->update([
                'status_rapor' => 'perlu_revisi',
                'diperiksa_oleh' => $adminId,
                'bagian_revisi' => $bagian,
                'catatan_revisi' => $catatan,
                'revisi_pada' => $now,
                'dibaca_admin_pada' => $now,
                'dibaca_guru_pada' => null,
            ]);

            DB::table('riwayat_perubahan')->insert([
                'id_rapor' => $rapor->id_rapor,
                'id_blok' => null,
                'id_pengguna' => $adminId,
                'isi_sebelum' => 'Status: ' . $statusLama,
                'isi_sesudah' => 'Diminta revisi (' . $bagian . '): ' . $catatan,
                'waktu_perubahan' => $now,
            ]);
        });

        return back()->with('success', 'Permintaan revisi beserta catatan telah dikirim ke guru.');
    }

    public function terbitkan($id_rapor)
    {
        $rapor = HeadRaport::findOrFail($id_rapor);

        if ($rapor->status_rapor !== 'disetujui' || is_null($rapor->disetujui_oleh)) {
            return back()->with('error', 'Rapor wajib disetujui terlebih dahulu sebelum diterbitkan.');
        }

        $now = now()->format('Y-m-d H:i:s');
        $rapor->update([
            'status_rapor' => 'diterbitkan',
            'diterbitkan_oleh' => $this->getAdminId(),
            'diterbitkan_pada' => $now,
            'dibaca_admin_pada' => $now,
        ]);

        return back()->with('success', 'Rapor berhasil diterbitkan dan kini dapat diakses oleh Wali Murid.');
    }

    public function destroy($id_rapor)
    {
        $rapor = HeadRaport::with('blok.dokumentasi')->findOrFail($id_rapor);

        DB::transaction(function () use ($rapor) {
            foreach ($rapor->blok as $blok) {
                if ($blok->lokasi_file) {
                    Storage::disk('public')->delete($blok->lokasi_file);
                }
                foreach ($blok->dokumentasi as $dok) {
                    Storage::disk('public')->delete($dok->lokasi_file);
                }
            }

            $blokIds = $rapor->blok->pluck('id_blok');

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

        return redirect()->route('admin.rapor.index')->with('success', 'Rapor berhasil dihapus.');
    }

    public function bukaUlang(Request $request, $id_rapor)
    {
        $request->validate([
            'bagian_revisi' => 'nullable|string|max:150',
            'alasan' => 'required|string|max:2000',
        ]);

        $rapor = HeadRaport::findOrFail($id_rapor);

        if ($rapor->status_rapor !== 'diterbitkan') {
            return back()->with('error', 'Hanya rapor berstatus "diterbitkan" yang dapat dibuka ulang.');
        }

        $bagian = trim((string) $request->input('bagian_revisi')) ?: 'Keseluruhan Rapor';
        $alasan = trim((string) $request->input('alasan'));
        $adminId = $this->getAdminId();
        $now = now()->format('Y-m-d H:i:s');

        DB::transaction(function () use ($rapor, $bagian, $alasan, $adminId, $now) {
            $statusLama = $rapor->status_rapor;

            $rapor->update([
                'status_rapor' => 'perlu_revisi',
                'diperiksa_oleh' => $adminId,
                'bagian_revisi' => $bagian,
                'catatan_revisi' => $alasan,
                'revisi_pada' => $now,
                'dibaca_admin_pada' => $now,
                'dibaca_guru_pada' => null,
                'diterbitkan_oleh' => null,
                'diterbitkan_pada' => null,
            ]);

            DB::table('riwayat_perubahan')->insert([
                'id_rapor' => $rapor->id_rapor,
                'id_blok' => null,
                'id_pengguna' => $adminId,
                'isi_sebelum' => 'Status: ' . $statusLama,
                'isi_sesudah' => 'Dibuka ulang ke perlu_revisi (' . $bagian . '). Catatan: ' . $alasan,
                'waktu_perubahan' => $now,
            ]);
        });

        return back()->with('success', 'Rapor terbit berhasil dibuka ulang untuk revisi beserta catatan ke guru.');
    }
}