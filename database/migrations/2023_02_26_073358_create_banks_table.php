<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('borrower_id')->nullable();
			$table->string('name');
			$table->string('address');
			$table->string('card_number');
			$table->string('account_number')->nullable();
			$table->string('account_type');
			$table->string('pin_number')->nullable();
            $table->timestamps();

			$table->foreign('borrower_id')->references('id')->on('borrowers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('banks');
    }
}
