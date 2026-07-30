<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->onDelete('set null');
            $table->decimal('montant', 10, 2);
            $table->enum('methode_paiement', ['especes', 'orange_money', 'mobile_money']);
            $table->enum('statut', ['en_attente', 'reussi', 'echec', 'rembourse'])->default('en_attente');
            $table->string('reference_transaction')->nullable();
            $table->text('description')->nullable();
            $table->datetime('date_paiement');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
