<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixPaiementsTableStructure extends Migration
{
    public function up()
    {
        Schema::table('paiements', function (Blueprint $table) {
            // Ajoutez les colonnes manquantes
            if (!Schema::hasColumn('paiements', 'reference')) {
                $table->string('reference')->nullable()->after('commande_id');
            }
            if (!Schema::hasColumn('paiements', 'statut')) {
                $table->string('statut')->default('en_attente')->after('methode');
            }
        });
    }

    public function down()
    {
        Schema::table('paiements', function (Blueprint $table) {
            // Optionnel : suppression des colonnes si nécessaire
            $table->dropColumn(['reference', 'statut']);
        });
    }
}