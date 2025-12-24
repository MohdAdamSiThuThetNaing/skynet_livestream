<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentOrdersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('payment_orders', function(Blueprint $table) {
			$table->id();
            $table->foreignId("user_id")->constrained();
			$table->string('transaction_id');
			$table->string('payment_service');
            $table->string('type')->default('subscription_price')->comment('subscription_price, topup, and match');
            $table->unsignedBigInteger('model_id')->nullable();
			$table->unsignedBigInteger('amount')->default(0);
			$table->string('status')->default('pending');
            $table->string('client')->default('web');
            $table->json('custom_properties');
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
		Schema::drop('payment_orders');
	}

}
