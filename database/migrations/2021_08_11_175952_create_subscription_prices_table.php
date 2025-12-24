<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionPricesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('subscription_prices', function(Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->string('display_name')->nullable();
			$table->string('label');
            $table->text('description')->nullable();
			$table->string('type')->default('round')->comment("match and round");
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('count')->default(0);
            $table->unsignedInteger('order')->default(0);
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
		Schema::drop('subscription_prices');
	}

}
