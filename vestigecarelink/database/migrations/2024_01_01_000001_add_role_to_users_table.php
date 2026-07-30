<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'medecin', 'admin'])->default('patient')->after('email');
            $table->string('phone')->nullable()->after('email');
            $table->date('date_naissance')->nullable()->after('phone');
            $table->enum('sexe', ['M', 'F'])->nullable()->after('date_naissance');
            $table->text('adresse')->nullable()->after('sexe');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'date_naissance', 'sexe', 'adresse']);
        });
    }
};
