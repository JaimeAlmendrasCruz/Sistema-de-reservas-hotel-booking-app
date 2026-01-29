<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioExtra extends Model
{
    use HasFactory;

    protected $table = 'servicios_extras';

    protected $fillable = [
        'nombre_servicio',
        'precio',
        'descripcion',
    ];
    
    // protected $casts = [
    //     'precio' => 'decimal:2',
    // ];

    public function reserva(){
        return $this->belongsToMany(Reserva::class)
            ->using(ReservaServicioExtra::class)
            ->withPivot('cantidad', 'subtotal')
            ->withTimestamps();
    }
}
