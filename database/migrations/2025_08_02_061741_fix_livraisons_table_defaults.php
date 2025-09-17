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
    // D'abord nettoyer les données existantes
    DB::table('livraisons')
        ->whereNull('transporteur')
        ->update(['transporteur' => 'Natbi Express']);

    DB::table('livraisons')
        ->whereNull('numero_suivi')
        ->update(['numero_suivi' => 'N/A']);

    DB::table('livraisons')
        ->whereNull('adresse')
        ->update(['adresse' => 'Adresse non spécifiée']);

    // Ensuite modifier les colonnes
    Schema::table('livraisons', function (Blueprint $table) {
        $table->string('transporteur')->default('Natbi Express')->change();
        $table->string('numero_suivi')->default('N/A')->change();
        $table->string('adresse')->default('Adresse non spécifiée')->change();
        $table->string('statut')->default('prete_a_expedier')->change();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('livraisons', function (Blueprint $table) {
            //
        });
    }
};
