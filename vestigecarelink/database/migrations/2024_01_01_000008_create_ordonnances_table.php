<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordonnances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained()->onDelete('cascade');
            $table->string('numero_ordonnance')->unique();
            $table->date('date_ordonnance');
            $table->date('date_validite')->nullable();
            $table->text('instructions_generales')->nullable();
            $table->enum('statut', ['active', 'partiellement_executee', 'executee', 'expiree'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordonnances');
    }
};
