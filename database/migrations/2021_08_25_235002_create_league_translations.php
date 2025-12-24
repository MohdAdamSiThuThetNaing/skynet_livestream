<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeagueTranslations extends Migration
{
    public function up()
    {
        Schema::create('league_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('league_id')->constrained();
            $table->string('locale')->index();
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('league_translations');
    }
}
