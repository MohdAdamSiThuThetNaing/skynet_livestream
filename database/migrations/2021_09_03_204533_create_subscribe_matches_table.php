<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscribeMatchesTable extends Migration
{
    public function up()
    {
        Schema::create('subscribe_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId("match_id")->constrained();
            $table->foreignId("user_id")->constrained();
            $table->foreignId("round_id")->nullable()->constrained();
            $table->string("model_type")->nullable()->comment("subscribe and gift");
            $table->unsignedBigInteger("model_id")->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscribe_matches');
    }
}
