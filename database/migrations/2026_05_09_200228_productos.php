<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //Creacion de la tabla productos
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');    
            $table->string('descripcion');  
            $table->decimal('precio', 10, 2);  
            $table->timestamps();
        });
    }

    // QUE LOS PRODUCTOS SOLO TENGAN, NOMBRE, DESCRIPCIÓN Y PRECIO, ESTO ES SENCILLO
//Models: protected $filable = [
//name, 
//price, 
//description ]:
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
