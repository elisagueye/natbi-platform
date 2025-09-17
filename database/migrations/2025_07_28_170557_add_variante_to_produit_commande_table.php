<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('produit_commande', function (Blueprint $table) {
            if (!Schema::hasColumn('produit_commande', 'variante')) {
                $table->string('variante')->nullable()->after('prix_unitaire');
            }
        });
    }

    public function down()
    {
        Schema::table('produit_commande', function (Blueprint $table) {
            $table->dropColumn('variante');
        });
    }
};