<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombres', 100);
            $table->string('apellidos', 100)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('nit', 30)->nullable();
            $table->string('razon_social', 150)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->boolean('activo')->default(1);
            $table->unsignedBigInteger('creado_por')->nullable();
            $table->timestamp('creado_el')->nullable();
            $table->unsignedBigInteger('modificado_por')->nullable();
            $table->timestamp('modificado_el')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
            $table->timestamp('eliminado_el')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
