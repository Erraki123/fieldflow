<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Change the enum to include all required statuses
        DB::statement("ALTER TABLE interventions MODIFY statut ENUM('nouveau', 'envoyee', 'acceptee', 'en_cours', 'termine', 'valide', 'rejete') NOT NULL DEFAULT 'nouveau'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE interventions MODIFY statut ENUM('nouveau','en_cours','termine','valide','rejete') NOT NULL DEFAULT 'nouveau'");
    }
};
