<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'doc',
        'nombre',
        'apellido',
        'fecha_nac',
        'licencia',
        'telefono'
    ];

    protected $hidden = ['password', 'remember_token'];

    // Scope para filtrar solo camioneros
    public function scopeCamioneros($query)
    {
        return $query->where('role', 'camionero');
    }

    // Relación con detalle de paquetes (asignados)
    public function detallePaquetes()
    {
        return $this->hasMany(DetallePaquete::class, 'user_id');
    }


    // Relación con camiones (muchos a muchos)
// En app/Models/User.php
public function camiones()
{
    return $this->belongsToMany(Camion::class, 'camionero_camiones')
        ->withPivot('fecha_asignacion')
        ->orderByDesc('fecha_asignacion');
}
public function paquetes()
{
    return $this->hasMany(Paquete::class, 'camionero_id');
}

    
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
