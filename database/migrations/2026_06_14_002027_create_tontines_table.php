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
        Schema::create('tontines', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->integer('montantMB')->default(0);
            $table->integer('montantBase');
            $table->integer('nombre_participants')->default(0);
            $table->enum('frequence', ['JOURNALIER', 'HEBDOMADAIRE', 'MENSUEL']);
            $table->date('date_debut'); // nouveau champ
            $table->foreignId('gerant_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
