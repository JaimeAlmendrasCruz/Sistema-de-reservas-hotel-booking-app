<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ReservaServicioExtra extends Pivot
{
    use HasFactory;

    protected $table = ['reserva_servicio_extra'];

    protected $fillable = [
        'reservaid',
        'servicio_extraid',
        'cantidad',
        'subtotal',
    ];
}
