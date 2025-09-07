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
        Schema::create('revision_detalle', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('revision_id')->constrained('revisiones')->onDelete('cascade');
            $table->string('descripcion');
            $table->integer('cantidad')->nullable();
            $table->string('estado')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('responsable')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revision_detalle');
    }
};
