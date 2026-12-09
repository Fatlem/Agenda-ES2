<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pejabat extends Model
{
    protected $fillable = ['nama', 'jabatan', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }
}
