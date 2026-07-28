<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->string('direccion');
            $table->foreignId('trucker_id')->constrained('truckers');
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('province_id')->constrained('provinces');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
