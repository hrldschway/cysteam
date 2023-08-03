<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptLoanBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_loan_balances', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('collection_transaction_id');
            $table->unsignedBigInteger('loan_id');
			$table->string('reference');
			$table->string('transaction_code');
			$table->decimal('principal_amount', 16, 2)->default(0);
            $table->decimal('interest_amount', 16, 2)->default(0);
            $table->decimal('vat_amount', 16, 2)->default(0);
            $table->decimal('penalty_amount', 16, 2)->default(0);
            $table->decimal('principal_balance', 16, 2)->default(0);
            $table->decimal('interest_balance', 16, 2)->default(0);
            $table->decimal('vat_balance', 16, 2)->default(0);
            $table->decimal('penalty_balance', 16, 2)->default(0);

            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
			$table->foreign('collection_transaction_id')->references('id')->on('collection_transactions')->onDelete('cascade');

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
        Schema::dropIfExists('receipt_loan_balances');
    }
}
