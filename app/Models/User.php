<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES = ['admin', 'sekretaris', 'pimpinan'];

    protected $fillable = ['name', 'email', 'password', 'role', 'pejabat_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pejabat(): BelongsTo
    {
        return $this->belongsTo(Pejabat::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Daftar id pejabat yang agendanya boleh diubah user ini. */
    public function editablePejabatIds(): array
    {
        return match ($this->role) {
            'admin' => Pejabat::pluck('id')->all(),
            'sekretaris' => $this->pejabat_id ? [$this->pejabat_id] : [],
            default => [],
        };
    }
}
