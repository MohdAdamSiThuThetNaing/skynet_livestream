<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Support;

class CreateSupportsTable extends Migration
{
    public function up()
    {
        Schema::create('supports', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->longText('value');
            $table->timestamps();
        });

        Support::create(['type' => 'support', 'value' => '']);
        Support::create(['type' => 'terms-and-condition', 'value' => '']);
        Support::create(['type' => 'policy-privacy', 'value' => '']);
    }

    public function down()
    {
        Schema::dropIfExists('supports');
    }
}
