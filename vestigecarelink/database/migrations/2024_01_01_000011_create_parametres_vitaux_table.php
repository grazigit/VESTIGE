<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_vitaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->enum('type_parametre', ['tension', 'glycemie', 'temperature', 'poids', 'frequence_cardiaque']);
            $table->decimal('valeur', 8, 2);
            $table->string('unite');
            $table->datetime('date_mesure');
            $table->text('notes')->nullable();
            $table->boolean('alerte_declenchee')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_vitaux');
    }
};
