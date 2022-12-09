<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollateralAtmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('collateral_atms', function (Blueprint $table) {
            $table->id();
			$table->string('bank');
			$table->string('account_name');
			$table->string('account_number');
			$table->string('account_type');
			$table->string('card_number');
			$table->date('expiration_date');
			$table->string('pin');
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
        Schema::dropIfExists('collateral_atms');
    }
}
