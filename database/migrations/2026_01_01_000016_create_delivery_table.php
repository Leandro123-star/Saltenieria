<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delivery', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('venta_id');
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->unsignedBigInteger('personal_id')->nullable();
            $table->string('direccion_entrega', 255);
            $table->string('referencia', 255)->nullable();
            $table->decimal('costo_envio', 10, 2)->default(0);
            $table->string('estado', 20)->default('pendiente');
            $table->timestamp('fecha_salida')->nullable();
            $table->timestamp('fecha_entrega')->nullable();
            $table->boolean('activo')->default(1);
            $table->unsignedBigInteger('creado_por')->nullable();
            $table->timestamp('creado_el')->nullable();
            $table->unsignedBigInteger('modificado_por')->nullable();
            $table->timestamp('modificado_el')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
            $table->timestamp('eliminado_el')->nullable();

            $table->foreign('venta_id')->references('id')->on('ventas')->cascadeOnDelete();
            $table->foreign('cliente_id')->references('id')->on('clientes')->nullOnDelete();
            $table->foreign('personal_id')->references('id')->on('personal')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery');
    }
};
