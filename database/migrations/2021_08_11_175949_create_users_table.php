<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('users', function(Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('uuid')->nullable()->unique();
			$table->string('name');
			$table->string('email')->nullable()->unique();
			$table->string('phone')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->unsignedBigInteger('balance_amount')->default(0);
            $table->unsignedBigInteger('balance_match')->default(0);
            $table->unsignedBigInteger('balance_replay')->default(0);
			$table->dateTime('email_verified_at')->nullable();
			$table->dateTime('phone_verified_at')->nullable();
			$table->string('password')->nullable();
			$table->string('remember_token', 100)->nullable();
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
		Schema::drop('users');
	}

}
