<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypesColumnToPaymentOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('payment_orders', function (Blueprint $table) {
            $table->string('buy_type', '15')->default('self')->after('client')->comment('self and gift');
            $table->string('phone_number')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('payment_orders', function (Blueprint $table) {
            $table->dropColumn('buy_type');
            $table->dropColumn('phone_number');
        });
    }
}
