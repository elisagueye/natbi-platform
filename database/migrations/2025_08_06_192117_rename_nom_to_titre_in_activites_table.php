<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameNomToTitreInActivitesTable extends Migration
{
    public function up()
    {
        Schema::table('activites', function (Blueprint $table) {
            $table->renameColumn('nom', 'titre');
        });
    }

    public function down()
    {
        Schema::table('activites', function (Blueprint $table) {
            $table->renameColumn('titre', 'nom');
        });
    }
}