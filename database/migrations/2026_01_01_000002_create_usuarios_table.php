<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('personal_id')->nullable();
            $table->string('usuario', 60)->unique();
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('remember_token', 100)->nullable();
            $table->timestamp('ultimo_login')->nullable();
            $table->boolean('activo')->default(1);
            $table->unsignedBigInteger('creado_por')->nullable();
            $table->timestamp('creado_el')->nullable();
            $table->unsignedBigInteger('modificado_por')->nullable();
            $table->timestamp('modificado_el')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
            $table->timestamp('eliminado_el')->nullable();

            $table->foreign('personal_id')->references('id')->on('personal')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
