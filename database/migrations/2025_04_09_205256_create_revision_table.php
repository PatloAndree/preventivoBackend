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
        Schema::create('revisiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tramo_id')->constrained()->onDelete('cascade');
            $table->integer('id_consol');
            // $table->integer('item_cartera')->nullable();
            $table->date('fecha_revision')->nullable();
            // $table->string('codigo_estructura')->nullable();
            $table->string('direccion')->nullable();
            $table->string('distrito')->nullable();
            $table->integer('altura_elemento')->nullable();
            $table->double('distancia')->nullable();
            $table->string('coordenada_lat')->nullable();
            $table->string('coordenada_lng')->nullable();
            $table->string('tipo_elemento')->nullable();
            $table->string('estructura')->nullable();
            $table->string('material_apoyo')->nullable();
            $table->string('nivel_tension')->nullable();
            $table->string('estado_estructura')->nullable();
            $table->integer('cantidad_herraje')->nullable();
            $table->string('estado_herraje')->nullable();
            $table->integer('cantidad_abrazadera')->nullable();
            $table->double('gasto')->nullable();
            $table->double('gasto_predicho')->nullable();
            $table->double('falla')->nullable();
            $table->string('riesgo_falla')->nullable();
            $table->string('resultado')->nullable();
            // $table->double('precision')->nullable();
            // $table->double('especifidad')->nullable();
            // $table->double('rcuadrado')->nullable();
            $table->integer('estado')->default(1);
            // $table->string('propietario_estructura')->nullable();
            // $table->string('tipo_spam')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revisiones');
    }
};
