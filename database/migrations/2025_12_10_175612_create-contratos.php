<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criatura_id');
            $table->foreignId('mago_id');
            $table->string('tarea');
            $table->integer('duracion_horas');
            $table->date('fecha_contrato');
            $table->integer('calificacion')->nullable();
            $table->timestamps();
            $table->foreign('criatura_id')->references('id')->on('criaturas');
            $table->foreign('mago_id')->references('id')->on('magos');
        });
    }

    public function down(): void {
    }
};
