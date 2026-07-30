<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('medecin_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->onDelete('set null');
            $table->datetime('date_consultation');
            $table->text('motif_consultation');
            $table->text('symptomes')->nullable();
            $table->text('examen_clinique')->nullable();
            $table->text('diagnostic')->nullable();
            $table->text('recommandations')->nullable();
            $table->decimal('tension_systolique', 5, 2)->nullable();
            $table->decimal('tension_diastolique', 5, 2)->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->integer('frequence_cardiaque')->nullable();
            $table->decimal('poids', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
