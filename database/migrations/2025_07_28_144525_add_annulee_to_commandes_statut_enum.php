<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE commandes MODIFY COLUMN statut ENUM('en_attente', 'payée', 'livrée', 'annulée') DEFAULT 'en_attente'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE commandes MODIFY COLUMN statut ENUM('en_attente', 'payée', 'livrée') DEFAULT 'en_attente'");
    }
};