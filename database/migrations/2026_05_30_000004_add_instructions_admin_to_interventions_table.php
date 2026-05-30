<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            if (!Schema::hasColumn('interventions', 'instructions_admin')) {
                $table->text('instructions_admin')->nullable()->after('description_probleme');
            }
        });
    }

    public function down(): void
    {
        Schema::table('interventions', function (Blueprint $table) {
            if (Schema::hasColumn('interventions', 'instructions_admin')) {
                $table->dropColumn('instructions_admin');
            }
        });
    }
};
