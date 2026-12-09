<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agenda extends Model
{
    protected $fillable = [
        'pejabat_id', 'tanggal', 'jam_mulai', 'jam_selesai',
        'kegiatan', 'lokasi', 'di_kantor', 'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'di_kantor' => 'boolean',
        ];
    }

    public function pejabat(): BelongsTo
    {
        return $this->belongsTo(Pejabat::class);
    }
}
