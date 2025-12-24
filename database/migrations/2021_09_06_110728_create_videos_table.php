<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideosTable extends Migration
{
    public function up()
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('uuid')->unique();
            $table->string("title");
            $table->string("slug");
            $table->text('description')->nullable();
            $table->string("url");
            $table->foreignId('user_id')->nullable()->constrained();
            $table->boolean("is_show");
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('videos');
    }
}
