<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Usuario extends Model implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract
{
    use Authenticatable, Authorizable, CanResetPassword, Notifiable, Auditable;

    protected $table = 'usuarios';
    public $timestamps = false;

    protected $fillable = [
        'personal_id', 'usuario', 'email', 'password',
        'remember_token', 'ultimo_login', 'activo',
        'creado_por', 'creado_el', 'modificado_por', 'modificado_el',
        'eliminado_por', 'eliminado_el',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'ultimo_login' => 'datetime',
        'creado_el' => 'datetime',
        'modificado_el' => 'datetime',
        'eliminado_el' => 'datetime',
        'activo' => 'boolean',
    ];

    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class, 'personal_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Rol::class, 'usuario_rol', 'usuario_id', 'rol_id');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'usuario_id');
    }

    public function cajas(): HasMany
    {
        return $this->hasMany(Caja::class, 'usuario_id');
    }

    public function tieneRol(string $nombre): bool
    {
        return $this->roles()->where('nombre', $nombre)->exists();
    }

    public function tienePermiso(string $permiso): bool
    {
        return $this->roles()
            ->where('roles.activo', 1)
            ->whereHas('permisos', fn ($q) => $q->where('nombre', $permiso)->where('permisos.activo', 1))
            ->exists();
    }

    public function permisos(): array
    {
        return $this->roles()
            ->where('roles.activo', 1)
            ->with(['permisos' => fn ($q) => $q->where('permisos.activo', 1)])
            ->get()
            ->pluck('permisos')
            ->flatten()
            ->pluck('nombre')
            ->unique()
            ->values()
            ->toArray();
    }

    public function getAuthIdentifierName(): string { return 'id'; }
    public function getAuthPasswordName(): string { return 'password'; }
    public function getRememberTokenName(): string { return 'remember_token'; }
}
