<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('rapports', function (Blueprint $table) {
        // Ajoute la colonne si elle n'existe pas
        if (!Schema::hasColumn('rapports', 'user_id')) {
            $table->foreignId('user_id')->constrained('users');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            //
        });
    }
};
