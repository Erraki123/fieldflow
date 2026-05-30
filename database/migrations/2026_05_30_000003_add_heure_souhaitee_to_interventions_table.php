<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            if (!Schema::hasColumn('interventions', 'heure_souhaitee')) {
                $table->time('heure_souhaitee')->nullable()->after('date_intervention');
            }
        });
    }

    public function down(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            if (Schema::hasColumn('interventions', 'heure_souhaitee')) {
                $table->dropColumn('heure_souhaitee');
            }
        });
    }
};
