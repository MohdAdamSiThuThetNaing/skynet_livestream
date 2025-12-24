<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddedTypeColumnsToGiftCardsTable extends Migration
{
    public function up()
    {
        Schema::table('gift_cards', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('owner_id');
            $table->string('type', 15)->default('coupon')->after('data')->comment('coupon and gift-card');
        });
    }

    public function down()
    {
        Schema::table('gift_cards', function (Blueprint $table) {
            $table->dropColumn('phone_number');
            $table->dropColumn('type');
        });
    }
}
