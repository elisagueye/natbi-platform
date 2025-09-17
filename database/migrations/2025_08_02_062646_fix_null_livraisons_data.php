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
    // Correction des données existantes
    \App\Models\Livraison::withoutEvents(function () {
        \App\Models\Livraison::whereNull('transporteur')
           ->update(['transporteur' => 'Natbi Express']);
        
        \App\Models\Livraison::whereNull('numero_suivi')
           ->update(['numero_suivi' => 'LIV-TEMP-'.rand(1000,9999)]);
           
        \App\Models\Livraison::whereNull('adresse')
           ->update(['adresse' => 'Adresse par défaut']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
