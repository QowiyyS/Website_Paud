<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HeadRaport extends Model
{
    protected $table = 'head_raport';

    protected $primaryKey = 'id_rapor';

    public $timestamps = false;

    protected $fillable = [
        'id_anak',
        'id_periode',
        'dibuat_oleh',
        'diperiksa_oleh',
        'diterbitkan_oleh',
        'status_rapor',
        'dibuat_pada',
        'diajukan_pada',
        'diterbitkan_pada',
        'disetujui_oleh',
        'disetujui_pada',
        'penilaian_agama',
        'refleksi_guru',
        'refleksi_orang_tua',
        'kehadiran',
        'tanggal_rapor',
        'karakter',
        'tumbuh_kembang',
        'bagian_revisi',
        'catatan_revisi',
        'revisi_pada',
        'dibaca_admin_pada',
        'dibaca_guru_pada',
    ];

    protected $casts = [
        'penilaian_agama' => 'array',
        'kehadiran' => 'array',
        'karakter' => 'array',
        'tumbuh_kembang' => 'array',
    ];

    /**
     * Relasi rapor dengan anak.
     */
    public function anak(): BelongsTo
    {
        return $this->belongsTo(
            Anak::class,
            'id_anak',
            'id_anak'
        );
    }

    /**
     * Relasi rapor dengan periode.
     */
    public function periode(): BelongsTo
    {
        return $this->belongsTo(
            PeriodeRapor::class,
            'id_periode',
            'id_periode'
        );
    }

    /**
     * Pengguna yang membuat rapor.
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'dibuat_oleh',
            'id_pengguna'
        );
    }

    /**
     * Pengguna yang memeriksa rapor.
     */
    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'diperiksa_oleh',
            'id_pengguna'
        );
    }

    /**
     * Pengguna yang menerbitkan rapor.
     */
    public function penerbit(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'diterbitkan_oleh',
            'id_pengguna'
        );
    }

    /**
     * Pengguna yang menyetujui rapor.
     */
    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'disetujui_oleh',
            'id_pengguna'
        );
    }

    /**
     * Relasi rapor dengan urutan seluruh section.
     */
    public function sections(): HasMany
    {
        return $this->hasMany(
            RaporSection::class,
            'id_rapor',
            'id_rapor'
        )->orderBy('urutan')->orderBy('id_section');
    }

    /**
     * Relasi rapor dengan isi atau blok rapor.
     */
    public function bagian(): HasMany
    {
        return $this->hasMany(
            BodyRaport::class,
            'id_rapor',
            'id_rapor'
        )->orderBy('urutan')->orderBy('id_blok');
    }

    /**
     * Alias relasi blok rapor (untuk kompatibilitas controller admin).
     */
    public function blok(): HasMany
    {
        return $this->bagian();
    }

    /**
     * Relasi rapor dengan riwayat perubahan.
     */
    public function riwayatPerubahan(): HasMany
    {
        return $this->hasMany(
            RiwayatPerubahan::class,
            'id_rapor',
            'id_rapor'
        );
    }

    /**
     * Alias relasi riwayat rapor (untuk kompatibilitas controller admin).
     */
    public function riwayat(): HasMany
    {
        return $this->riwayatPerubahan();
    }

    /**
     * Apakah rapor berstatus diajukan dan belum dibuka/dicek oleh Admin/Kepala Sekolah.
     */
    public function isBelumDibukaAdmin(): bool
    {
        return $this->status_rapor === 'diajukan' && empty($this->dibaca_admin_pada);
    }

    /**
     * Apakah rapor berstatus perlu revisi dan belum dibuka/dicek oleh Guru.
     */
    public function isBelumDibukaGuru(): bool
    {
        return $this->status_rapor === 'perlu_revisi' && empty($this->dibaca_guru_pada);
    }
}
