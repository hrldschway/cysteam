<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDisbursementPettyCashTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('disbursement_petty_cash', function (Blueprint $table) {
            $table->unsignedBigInteger('disbursement_id');
            $table->unsignedBigInteger('petty_cash_id');
            $table->timestamps();

            $table->primary(['disbursement_id', 'petty_cash_id'], 'disbursement_id_petty_cash_id_primary');
            $table->foreign('disbursement_id')->references('id')->on('disbursements');
            $table->foreign('petty_cash_id')->references('id')->on('petty_cashes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('disbursement_petty_cash');
    }
}
