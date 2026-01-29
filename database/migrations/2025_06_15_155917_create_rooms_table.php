<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string("codigo");
            $table->integer("capacidad");
            $table->decimal("precio");
            $table->text("descripcion");
            $table->string("fotosURL")->nullable();
            $table->foreignId("tipo_habitacionId")->constrained("room_types");
            $table->foreignId("estado")->constrained("room_states");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
