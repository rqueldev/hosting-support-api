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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->index();
            $table->string('identification', 50)->unique();
            $table->string('email', 150)->nullable();
            $table->timestamps(); // created_at, updated_at. Necesario para registrar la fecha de actualización si un cliente hace mas solicitudes de soporte y se actualiza su información de contacto
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
