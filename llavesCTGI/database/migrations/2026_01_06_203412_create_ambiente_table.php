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
        Schema::create('ambiente', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('Ambien_Nombre', 100);
            $table->string('Ambien_Capacidad', 100);
            $table->string('Ambien_Foto', 100);
            $table->string('Ambien_Observaciones', 100);
            $table->tinyInteger('Ambien_Estado');
            $table->unsignedBigInteger('Tipo_A_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambiente');
    }
};
