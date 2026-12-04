<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Anak extends Model
{
    protected $table = 'anak';

    protected $primaryKey = 'id_anak';

    public $timestamps = false;

    protected $fillable = [
        'nis', 'nama_anak', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'kelompok',
        'nama_panggilan', 'usia', 'berat_badan', 'tinggi_badan', 'lingkar_kepala', 'anak_ke',
        'jumlah_saudara', 'cita_cita', 'hobby', 'riwayat_penyakit', 'makanan_dihindari', 'minuman_dihindari',
        'nama_ayah', 'ttl_ayah', 'pekerjaan_ayah', 'pendidikan_ayah', 'pendapatan_ayah', 'usia_ayah', 'alamat_ayah', 'no_hp_ayah',
        'nama_ibu', 'ttl_ibu', 'pekerjaan_ibu', 'pendidikan_ibu', 'pendapatan_ibu', 'usia_ibu', 'alamat_ibu', 'no_hp_ibu',
    ];

    public function rapor(): HasMany
    {
        return $this->hasMany(HeadRaport::class, 'id_anak', 'id_anak');
    }

    public function wali(): BelongsToMany
    {
        return $this->belongsToMany(Pengguna::class, 'wali_anak', 'id_anak', 'id_pengguna', 'id_anak', 'id_pengguna')
            ->using(WaliAnak::class)
            ->withPivot('hubungan', 'utama');
    }
}
