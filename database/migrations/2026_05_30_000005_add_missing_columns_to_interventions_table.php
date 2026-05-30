<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            // Add missing foreign key columns
            if (!Schema::hasColumn('interventions', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('cascade')->after('category_id');
            }
            
            // Add missing coordinate columns
            if (!Schema::hasColumn('interventions', 'client_lat')) {
                $table->decimal('client_lat', 10, 8)->nullable()->after('adresse_intervention');
            }
            if (!Schema::hasColumn('interventions', 'client_lng')) {
                $table->decimal('client_lng', 11, 8)->nullable()->after('client_lat');
            }
            
            // Add montant_main_oeuvre if missing
            if (!Schema::hasColumn('interventions', 'montant_main_oeuvre')) {
                $table->decimal('montant_main_oeuvre', 10, 2)->default(0)->after('motif_rejet');
            }
            
            // Add timestamp columns if missing
            if (!Schema::hasColumn('interventions', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('motif_rejet');
            }
            if (!Schema::hasColumn('interventions', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('accepted_at');
            }
            if (!Schema::hasColumn('interventions', 'finished_at')) {
                $table->timestamp('finished_at')->nullable()->after('started_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            $columns = [
                'created_by', 'client_lat', 'client_lng', 'montant_main_oeuvre',
                'accepted_at', 'started_at', 'finished_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('interventions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
