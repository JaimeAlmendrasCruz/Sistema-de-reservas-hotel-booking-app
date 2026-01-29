<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuarioId',
        'habitacionId',
        'fecha_entrada',
        'fecha_salida',
        'fecha_creacion',
        'monto_total',
        'estado_reserva',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, "usuarioId");
    }

    public function room()
    {
        return $this->belongsTo(Room::class, "habitacionId");
    }

    public function reserva_state()
    {
        return $this->belongsTo(ReservaState::class, "estado_reserva");
    }

    public function pago()
    {
        return $this->hasMany(Pago::class, "reservaid");
    }

    public function servicio_extra()
    {
        return $this->belongsToMany(ServicioExtra::class)
            ->using(ReservaServicioExtra::class)
            ->withPivot('cantidad', 'subtotal')
            ->withTimestamps();
    }
}
