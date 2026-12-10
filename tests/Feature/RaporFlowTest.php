<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\HeadRaport;
use App\Models\Pengguna;
use App\Models\PeriodeRapor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class RaporFlowTest extends TestCase
{
    use DatabaseTransactions;

    private function createFixtures(): array
    {
        $admin = Pengguna::where('peran', 'admin')->first();
        if (!$admin) {
            $admin = Pengguna::create([
                'nama_lengkap' => 'Kepala Sekolah Test',
                'email' => 'kepsek-test-' . Str::random(6) . '@example.com',
                'password' => bcrypt('password'),
                'peran' => 'admin',
                'status_aktif' => 1,
            ]);
        }

        $anak = Anak::create([
            'nis' => 'TST' . random_int(10000, 99999),
            'nama_anak' => 'Ananda Uji Rapor',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2021-05-10',
            'kelompok' => 'TK A',
        ]);

        $periode = PeriodeRapor::firstOrFail();

        return [$admin, $anak, $periode];
    }

    public function test_create_store_show_edit_update_rapor_with_reordered_sections_and_three_models(): void
    {
        Storage::fake('public');
        [$admin, $anak, $periode] = $this->createFixtures();

        // 1. Cek halaman create rapor
        $createRes = $this->actingAs($admin)->get(route('rapor.create'));
        $createRes->assertOk();
        $createRes->assertSee('id="rapor-form"', false);
        $createRes->assertSee('id="rapor-sections-container"', false);
        $createRes->assertSee('Tambah Poin Penilaian');

        // 2. Store rapor dengan 3 model penilaian yang posisinya digeser:
        //    Urutan: [Aspek Uraian] -> [Agama] -> [Aspek Tabel Checklist] -> [Karakter] -> [Aspek Dokumentasi] -> [Tumbuh] -> [Refleksi Guru] -> [Refleksi Orang Tua] -> [Kehadiran]
        $uuidNarasi = (string) Str::uuid();
        $uuidTabel = (string) Str::uuid();
        $uuidDok = (string) Str::uuid();

        $tabelJson = json_encode([
            'version' => 1,
            'headers' => ['Aspek Motorik', 'Penilaian'],
            'rows' => [
                ['Berjalan seimbang', 'Baik'],
                ['Menggunting pola', 'Cukup'],
            ],
            'ratingIndex' => 1,
            'ratingOptions' => ['Baik', 'Cukup', 'Kurang'],
            'note' => 'Keterangan: Baik, Cukup, Kurang',
        ]);

        $fakeImage = UploadedFile::fake()->create('kegiatan.jpg', 120, 'image/jpeg');

        $storePayload = [
            'id_anak' => $anak->id_anak,
            'id_periode' => $periode->id_periode,
            'aksi' => 'draf',
            'sections' => [
                ['key' => 'lingkup', 'type' => 'standar', 'input_key' => 'lingkup', 'position' => 1],
                ['key' => "new:$uuidNarasi", 'type' => 'tambahan', 'input_key' => 'n1', 'position' => 2],
                ['key' => 'agama', 'type' => 'standar', 'input_key' => 'agama', 'position' => 3],
                ['key' => "new:$uuidTabel", 'type' => 'tambahan', 'input_key' => 'n2', 'position' => 4],
                ['key' => 'karakter', 'type' => 'standar', 'input_key' => 'karakter', 'position' => 5],
                ['key' => "new:$uuidDok", 'type' => 'tambahan', 'input_key' => 'n3', 'position' => 6],
                ['key' => 'tumbuh', 'type' => 'standar', 'input_key' => 'tumbuh', 'position' => 7],
                ['key' => 'refleksi-guru', 'type' => 'standar', 'input_key' => 'refleksi-guru', 'position' => 8],
                ['key' => 'refleksi-orang-tua', 'type' => 'standar', 'input_key' => 'refleksi-orang-tua', 'position' => 9],
                ['key' => 'kehadiran', 'type' => 'standar', 'input_key' => 'kehadiran', 'position' => 10],
            ],
            'judul' => [
                'n1' => 'Motorik Halus',
                'n2' => 'Checklist Kemandirian',
                'n3' => 'Dokumentasi Proyek Seni',
            ],
            'tipe' => [
                'n1' => 'narasi',
                'n2' => 'tabel',
                'n3' => 'dokumentasi',
            ],
            'narasi' => [
                'n1' => 'Ananda mampu memegang pensil dengan sangat baik.',
                'n2' => '',
                'n3' => 'Ananda antusias membuat kolase daun kering.',
            ],
            'tabel' => [
                'n2' => $tabelJson,
            ],
            'foto' => [
                'n3' => [$fakeImage],
            ],
            'caption' => [
                'n3' => 'Foto kolase daun',
            ],
            'agama' => [
                1 => ['kelompok' => 'Tilawati', 'item' => 'Jilid PAUD', 'nilai' => 'Mumtaz'],
            ],
            'karakter' => [
                1 => ['item' => 'Mandiri', 'nilai' => 'M'],
            ],
            'tumbuh_kembang' => [
                1 => ['item' => 'Tinggi Badan', 'nilai' => 'Baik'],
            ],
            'refleksi_guru' => 'Perkembangan sangat positif.',
            'refleksi_orang_tua' => '',
            'kehadiran' => ['sakit' => 1, 'izin' => 0, 'tanpa_keterangan' => 0],
        ];

        $storeRes = $this->actingAs($admin)->post(route('rapor.store'), $storePayload);
        $storeRes->assertRedirect(route('rapor.index'));
        $storeRes->assertSessionHas('success');

        $rapor = HeadRaport::with(['bagian.dokumentasi', 'sections'])
            ->where('id_anak', $anak->id_anak)
            ->where('id_periode', $periode->id_periode)
            ->firstOrFail();

        $this->assertCount(3, $rapor->bagian);
        $this->assertCount(10, $rapor->sections);

        // 3. Cek tampilan SHOW rapor: urutan harus persis sesuai yang digeser!
        $showRes = $this->actingAs($admin)->get(route('rapor.show', $rapor->id_rapor));
        $showRes->assertOk();
        $html = $showRes->getContent();

        $posNarasi = strpos($html, 'A. Motorik Halus');
        $posAgama = strpos($html, 'B. Perkembangan Agama');
        $posTabel = strpos($html, 'C. Checklist Kemandirian');
        $posKarakter = strpos($html, 'D. Karakter');
        $posDok = strpos($html, 'E. Dokumentasi Proyek Seni');
        $posTumbuh = strpos($html, 'F. Tumbuh Kembang Anak');

        $this->assertNotFalse($posNarasi, 'Aspek A. Motorik Halus tidak ditemukan');
        $this->assertNotFalse($posAgama, 'B. Perkembangan Agama tidak ditemukan');
        $this->assertNotFalse($posTabel, 'C. Checklist Kemandirian tidak ditemukan');
        $this->assertNotFalse($posKarakter, 'D. Karakter tidak ditemukan');
        $this->assertNotFalse($posDok, 'E. Dokumentasi Proyek Seni tidak ditemukan');
        $this->assertNotFalse($posTumbuh, 'F. Tumbuh Kembang Anak tidak ditemukan');

        $this->assertTrue(
            $posNarasi < $posAgama && $posAgama < $posTabel && $posTabel < $posKarakter && $posKarakter < $posDok && $posDok < $posTumbuh,
            'Urutan section di halaman show rapor tidak sesuai urutan yang diatur guru!'
        );

        // Pastikan tabel checklist dirender rapi (bukan JSON mentah)
        $showRes->assertSee('Berjalan seimbang');
        $showRes->assertSee('Keterangan: Baik, Cukup, Kurang');
        $showRes->assertDontSee('"version":1', false);
        // Pastikan dokumentasi & caption tampil
        $showRes->assertSee('Foto kolase daun');

        // 4. Cek halaman EDIT rapor tampilannya konsisten dengan create
        $editRes = $this->actingAs($admin)->get(route('rapor.edit', $rapor->id_rapor));
        $editRes->assertOk();
        $editRes->assertSee('id="rapor-form"', false);
        $editRes->assertSee('id="rapor-sections-container"', false);
        $editRes->assertSee('data-agama-group="Tilawati"', false);
        $editRes->assertSee('data-custom-table', false);
        $editRes->assertSee('Tambah Poin Penilaian');

        // 5. Update rapor: geser Checklist Kemandirian ke urutan paling atas (sebelum Motorik Halus) dan hapus Refleksi Orang Tua
        $blokNarasi = $rapor->bagian->firstWhere('judul_bagian', 'Motorik Halus');
        $blokTabel = $rapor->bagian->firstWhere('judul_bagian', 'Checklist Kemandirian');
        $blokDok = $rapor->bagian->firstWhere('judul_bagian', 'Dokumentasi Proyek Seni');

        $updatePayload = [
            'aksi' => 'draf',
            'sections' => [
                ['key' => 'body:' . $blokTabel->id_blok, 'type' => 'tambahan', 'input_key' => 'b' . $blokTabel->id_blok, 'position' => 1],
                ['key' => 'body:' . $blokNarasi->id_blok, 'type' => 'tambahan', 'input_key' => 'b' . $blokNarasi->id_blok, 'position' => 2],
                ['key' => 'agama', 'type' => 'standar', 'input_key' => 'agama', 'position' => 3],
                ['key' => 'karakter', 'type' => 'standar', 'input_key' => 'karakter', 'position' => 4],
                ['key' => 'body:' . $blokDok->id_blok, 'type' => 'tambahan', 'input_key' => 'b' . $blokDok->id_blok, 'position' => 5],
                ['key' => 'kehadiran', 'type' => 'standar', 'input_key' => 'kehadiran', 'position' => 6],
            ],
            'judul' => [
                'b' . $blokTabel->id_blok => 'Checklist Kemandirian',
                'b' . $blokNarasi->id_blok => 'Motorik Halus Revisi',
                'b' . $blokDok->id_blok => 'Dokumentasi Proyek Seni',
            ],
            'tipe' => [
                'b' . $blokTabel->id_blok => 'tabel',
                'b' . $blokNarasi->id_blok => 'narasi',
                'b' . $blokDok->id_blok => 'dokumentasi',
            ],
            'narasi' => [
                'b' . $blokNarasi->id_blok => 'Narasi setelah diedit.',
                'b' . $blokDok->id_blok => 'Ananda antusias membuat kolase daun kering.',
            ],
            'tabel' => [
                'b' . $blokTabel->id_blok => $tabelJson,
            ],
            'agama' => [
                1 => ['kelompok' => 'Tilawati', 'item' => 'Jilid PAUD', 'nilai' => 'Jayyid Jiddan'],
            ],
            'karakter' => [
                1 => ['item' => 'Mandiri', 'nilai' => 'M'],
            ],
            'kehadiran' => ['sakit' => 0, 'izin' => 1, 'tanpa_keterangan' => 0],
        ];

        $updateRes = $this->actingAs($admin)->put(route('rapor.update', $rapor->id_rapor), $updatePayload);
        $updateRes->assertRedirect(route('rapor.index'));
        $updateRes->assertSessionHas('success');

        // 6. Cek ulang SHOW rapor setelah update
        $showAfterRes = $this->actingAs($admin)->get(route('rapor.show', $rapor->id_rapor));
        $showAfterRes->assertOk();
        $htmlAfter = $showAfterRes->getContent();

        $posTabelNew = strpos($htmlAfter, 'A. Checklist Kemandirian');
        $posNarasiNew = strpos($htmlAfter, 'B. Motorik Halus Revisi');
        $posAgamaNew = strpos($htmlAfter, 'C. Perkembangan Agama');

        $this->assertNotFalse($posTabelNew);
        $this->assertNotFalse($posNarasiNew);
        $this->assertNotFalse($posAgamaNew);
        $this->assertTrue($posTabelNew < $posNarasiNew && $posNarasiNew < $posAgamaNew);

        // Refleksi Orang Tua yang dihapus tidak boleh muncul lagi
        $showAfterRes->assertDontSee('Refleksi Orang Tua');
    }
}
