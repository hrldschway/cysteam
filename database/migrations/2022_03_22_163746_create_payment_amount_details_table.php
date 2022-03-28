<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentAmountDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_amount_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wallet_transaction_id')->nullable();
            $table->unsignedBigInteger('source_id');
            $table->string('source_type');
            $table->decimal('input_amount', 16, 2)->default(0);
            $table->decimal('wallet_amount', 16, 2)->default(0);
            $table->timestamps();

            $table->foreign('wallet_transaction_id')->references('id')->on('wallet_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_amount_details');
    }
}
