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
        Schema::create('instructor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('Instruc_Nombres', 100);
            $table->string('Instruc_Apellidos', 100);
            $table->string('Instruc_Documento', 11);
            $table->string('Instruc_EmailInstitucional', 200);
            $table->string('Instruc_EmailAlternativo', 200);
            $table->string('Instruc_Celular', 100);
            $table->string('Instruc_Foto', 255);
            $table->tinyInteger('Instruc_Estado');
            $table->unsignedBigInteger('Tipo_vinculacion_id');
            $table->unsignedBigInteger('area_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructor');
    }
};
