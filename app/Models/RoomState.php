<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomState extends Model
{
    use HasFactory;

    protected $fillable = ["estado"];

    public function room()
    {
        return $this->hasMany(Room::class, "tipo_habitacionId");
    }
}
