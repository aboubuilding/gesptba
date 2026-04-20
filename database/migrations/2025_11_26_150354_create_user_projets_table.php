<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_projets', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('utilisateur_id')->nullable();
            $table->bigInteger('projet_id')->nullable();
            $table->tinyInteger('statut')->default(1);
            $table->integer('etat')->default(1);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_projets');
    }
};
