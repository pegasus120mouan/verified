<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'nom')) {
                $table->string('nom', 255)->nullable()->after('name');
            }
            if (! Schema::hasColumn('users', 'prenoms')) {
                $table->string('prenoms', 255)->nullable()->after('nom');
            }
        });

        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $legacyName = trim((string) ($user->name ?? ''));
            $nom = trim((string) ($user->nom ?? ''));
            $prenoms = trim((string) ($user->prenoms ?? ''));

            if ($nom === '' && $prenoms === '' && $legacyName !== '') {
                $nom = $legacyName;
            }

            $fullName = trim($prenoms.' '.$nom) ?: $legacyName;

            DB::table('users')->where('id', $user->id)->update([
                'nom' => $nom !== '' ? $nom : null,
                'prenoms' => $prenoms !== '' ? $prenoms : null,
                'name' => $fullName !== '' ? $fullName : $legacyName,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'prenoms')) {
                $table->dropColumn('prenoms');
            }
            if (Schema::hasColumn('users', 'nom')) {
                $table->dropColumn('nom');
            }
        });
    }
};
