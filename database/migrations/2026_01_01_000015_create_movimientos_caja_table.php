<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movimientos_caja', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('caja_id');
            $table->string('tipo', 20);
            $table->string('concepto', 150);
            $table->decimal('monto', 10, 2)->default(0);
            $table->timestamp('fecha')->nullable();
            $table->string('observacion', 255)->nullable();

            $table->foreign('caja_id')->references('id')->on('cajas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_caja');
    }
};
