<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RaporSection extends Model
{
    protected $table = 'rapor_section';

    protected $primaryKey = 'id_section';

    public $timestamps = false;

    protected $fillable = [
        'id_rapor',
        'section_key',
        'section_type',
        'id_blok',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function rapor(): BelongsTo
    {
        return $this->belongsTo(
            HeadRaport::class,
            'id_rapor',
            'id_rapor'
        );
    }

    public function blok(): BelongsTo
    {
        return $this->belongsTo(
            BodyRaport::class,
            'id_blok',
            'id_blok'
        );
    }
}
