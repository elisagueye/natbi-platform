<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('activites', function (Blueprint $table) {
            // Vérifie si la colonne existe avant de tenter de la supprimer
            if (Schema::hasColumn('activites', 'type')) {
                $table->dropColumn('type');
            }
            
            // Ajoute la colonne proprement
            $table->string('type')->nullable()->after('publie');
        });
    }

    public function down()
    {
        Schema::table('activites', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};