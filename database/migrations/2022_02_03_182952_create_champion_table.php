<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChampionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('champion', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string("slug")->nullable();
            $table->string('firstmatch')->nullable();
            $table->string('secondmatch')->nullable();
            $table->string("live_url")->nullable();
            $table->string("channel_arn")->nullable();
            $table->timestamp("date");
            $table->softDeletes();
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
        Schema::dropIfExists('champion');
    }
}
