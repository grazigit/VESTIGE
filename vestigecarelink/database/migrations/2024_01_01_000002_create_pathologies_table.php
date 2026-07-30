<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pathologies', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('categorie')->nullable();
            $table->json('symptomes')->nullable(); // Stockage JSON des symptômes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pathologies');
    }
};
