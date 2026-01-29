<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = ["tipo_habitacion"];
    
    public function room()
    {
        return $this->hasMany(Room::class, "tipo_habitacionId");
    }
}
