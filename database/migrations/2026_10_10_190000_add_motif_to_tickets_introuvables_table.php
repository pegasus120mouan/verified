<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets_introuvables', function (Blueprint $table) {
            if (! Schema::hasColumn('tickets_introuvables', 'motif')) {
                $table->string('motif', 500)->nullable()->after('raison');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets_introuvables', function (Blueprint $table) {
            if (Schema::hasColumn('tickets_introuvables', 'motif')) {
                $table->dropColumn('motif');
            }
        });
    }
};
