<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // rdv_rappel, paiement_confirmation, alerte_sante, etc.
            $table->string('titre');
            $table->text('message');
            $table->enum('canal', ['email', 'sms', 'whatsapp', 'app']);
            $table->enum('statut', ['en_attente', 'envoye', 'echec'])->default('en_attente');
            $table->datetime('date_envoi')->nullable();
            $table->boolean('lu')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
