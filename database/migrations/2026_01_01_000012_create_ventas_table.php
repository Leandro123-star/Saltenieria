<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id')->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('caja_id')->nullable();
            $table->timestamp('fecha')->nullable();
            $table->string('tipo_venta', 30)->default('local');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('estado', 20)->default('pendiente');
            $table->string('observacion', 255)->nullable();
            $table->boolean('activo')->default(1);
            $table->unsignedBigInteger('creado_por')->nullable();
            $table->timestamp('creado_el')->nullable();
            $table->unsignedBigInteger('modificado_por')->nullable();
            $table->timestamp('modificado_el')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
            $table->timestamp('eliminado_el')->nullable();

            $table->foreign('cliente_id')->references('id')->on('clientes')->nullOnDelete();
            $table->foreign('usuario_id')->references('id')->on('usuarios')->restrictOnDelete();
            $table->foreign('caja_id')->references('id')->on('cajas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
