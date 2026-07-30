<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicaments', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('forme')->nullable(); // comprimé, sirop, etc.
            $table->string('dosage')->nullable();
            $table->text('description')->nullable();
            $table->decimal('prix_unitaire', 8, 2)->nullable();
            $table->integer('stock_actuel')->default(0);
            $table->integer('stock_minimum')->default(10);
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicaments');
    }
};
