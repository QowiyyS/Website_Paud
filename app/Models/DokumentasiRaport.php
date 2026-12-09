<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumentasiRaport extends Model
{
    protected $table = 'dokumentasi_raport';

    protected $primaryKey = 'id_dokumentasi';

    public $timestamps = false;

    protected $fillable = [
        'id_blok',
        'lokasi_file',
        'caption',
    ];

    public function bagian(): BelongsTo
    {
        return $this->belongsTo(BodyRaport::class, 'id_blok', 'id_blok');
    }
}
