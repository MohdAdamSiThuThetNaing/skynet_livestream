<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddedOwnerIdColumnToGiftCardsTable extends Migration
{
    public function up()
    {
        Schema::table('gift_cards', function (Blueprint $table) {
            $table->foreignId('owner_id')->after('user_id')->nullable()->constrained("users");
        });
    }

    public function down()
    {
        Schema::table('gift_cards', function (Blueprint $table) {
            $table->dropForeign('gift_cards_owner_id_foreign');
            $table->dropColumn('owner_id');
        });
    }
}
