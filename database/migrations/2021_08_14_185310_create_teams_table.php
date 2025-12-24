<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeamsTable extends Migration
{
    public function up()
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('uuid')->unique();
            $table->string("short_name");
            $table->string("slug")->unique();
            $table->text("history")->nullable();
            $table->foreignId("country_id")->constrained();
            $table->foreignId("venue_id")->constrained();
            $table->unsignedInteger("founded")->nullable();
            $table->boolean("national")->default(false);
            $table->string("website")->nullable();
            $table->string("facebook")->nullable();
            $table->string("twitter")->nullable();
            $table->string("youtube")->nullable();
            $table->string("instagram")->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('teams');
    }
}
