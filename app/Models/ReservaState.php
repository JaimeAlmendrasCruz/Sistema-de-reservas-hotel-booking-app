<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservaState extends Model
{
    use HasFactory;

    protected $fillable = ["estado"];

    public function reserva(){
        return $this->hasMany(Reserva::class, "estado_reserva");
    }
}
