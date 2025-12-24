<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeagueSeasonTeamTable extends Migration
{
    public function up()
    {
        Schema::create('league_season_team', function (Blueprint $table) {
            $table->id();
            $table->foreignId("league_id")->constrained();
            $table->foreignId("season_id")->constrained();
            $table->foreignId("team_id")->constrained();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('league_season_team');
    }
}
