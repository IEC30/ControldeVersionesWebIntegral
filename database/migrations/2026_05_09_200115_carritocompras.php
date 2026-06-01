<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carritocompras', function (Blueprint $table) {
            $table->id();

            // El identificador de la sesión del navegador
            $table->string('session_id')->index();

            // Datos generales que suele tener un carrito
            $table->integer('total_articulos')->default(0);
            $table->decimal('monto_total', 10, 2)->default(0.00);

            // Estado por si quieres "limpiar" carritos viejos después
            $table->string('estado')->default('activo'); // activo, completado, abandonado

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
