<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('taller_id')->constrained('talleres')->restrictOnDelete();
            $table->string('nombre_alumno');
            $table->string('email');
            $table->string('telefono')->nullable();
            $table->timestamps();

            $table->unique(['taller_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
