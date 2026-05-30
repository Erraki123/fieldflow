<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('technicien_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('type_intervention');
            $table->text('description_probleme');
            $table->text('instructions_admin')->nullable();
            $table->enum('statut', ['envoyee','acceptee','en_cours','termine','valide','rejete'])->default('envoyee');
            $table->enum('priorite', ['normal','urgent','critique'])->default('normal');
            $table->date('date_intervention');
            $table->time('heure_souhaitee')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->string('adresse_intervention')->nullable();
            $table->decimal('client_lat', 10, 8)->nullable();
            $table->decimal('client_lng', 11, 8)->nullable();
            $table->text('notes_technicien')->nullable();
            $table->text('motif_rejet')->nullable();
            $table->decimal('montant_main_oeuvre', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
