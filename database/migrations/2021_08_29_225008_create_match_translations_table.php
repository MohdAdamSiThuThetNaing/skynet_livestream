<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchTranslationsTable extends Migration
{
    public function up()
    {
        Schema::create('match_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained();
            $table->string('locale')->index();
            $table->string('title');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('match_translations');
    }
}
