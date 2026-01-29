<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
 
class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'ap',
        'am',
        'email',
        'ci',
        'telefono',
        'direccion',
        'rolId',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, "rolId");
    }

    public function reserva()
    {
        return $this->hasMany(Role::class, "usuarioId");
    }

    public function isAdmin(): bool
    {
        return $this->role && $this->role->role_name === 'administrador';
    }

     // Método alternativo si prefieres usar el nombre del rol
    public function hasRole($roleName)
    {
        return $this->role && $this->role->role_name === $roleName;
    }

    // Método requerido por Filament para controlar el acceso al panel
    public function canAccessFilament(): bool
    {
        return $this->isAdmin();
    }
}
