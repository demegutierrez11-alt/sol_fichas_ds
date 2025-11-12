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
        Schema::create('sol_ficha_ds', function (Blueprint $table) {
            $table->id('id');
            $table->integer('nivel_estudios_padre');
            $table->integer('nivel_estudios_madre');
            $table->string('con_quien_vives', 255);
            $table->decimal('ingresos_padre',15,2);
            $table->decimal('ingresos_madre',15,2);
            $table->decimal('ingresos_hermano',15,2);
            $table->decimal('ingresos_propios',15,2);
            $table->decimal('total_ingresos',15,2);
            $table->string('ocupacion_padre', 255);
            $table->string('ocupacion_madre', 255);
            $table->string('de_quien_dependes', 255);
            $table->string('casa_vives', 255);
            $table->integer('cuartos_casa');        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sol_ficha_ds');
    }
};
