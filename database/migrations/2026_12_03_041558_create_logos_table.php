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
        Schema::create('logos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pedido_id')->constrained()->cascadeOnDelete();
    $table->string('nombre');
    $table->string('imagen')->nullable(); // ruta de la imagen de referencia
    $table->string('ubicacion'); // pecho izquierdo, espalda, frente de gorra...
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logos');
    }
};
