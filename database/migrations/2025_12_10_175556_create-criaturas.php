<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('criaturas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('especie_magica');
            $table->string('temperamento');
            $table->text('poderes_especiales');
            $table->string('dieta');
            $table->decimal('precio_hora', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('criaturas');
    }
};
