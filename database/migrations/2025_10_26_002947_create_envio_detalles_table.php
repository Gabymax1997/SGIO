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
        Schema::create('envio_detalles', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('envio_id');
    $table->unsignedBigInteger('id_producto');
    $table->string('detalle');
    $table->integer('cantidad');
    $table->timestamps();

    $table->foreign('envio_id')->references('id')->on('envios')->onDelete('cascade');
    $table->foreign('id_producto')->references('id_producto')->on('productos');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('envio_detalles');
    }
};
