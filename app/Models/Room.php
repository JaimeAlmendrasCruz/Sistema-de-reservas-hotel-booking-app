<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['codigo', 'capacidad', 'precio', 'descripcion', 'fotosURL', 'tipo_habitacionId', 'estado'];

    public function room_type()
    {
        return $this->BelongsTo(RoomType::class, "tipo_habitacionId");
    }

    public function room_state()
    {
        return $this->BelongsTo(RoomState::class, "estado");
    }

    public function reserva()
    {
        return $this->hasMany(Reserva::class, "habitacionId");
    }
}
