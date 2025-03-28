<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLoanIdAndCollectionTransactionIdToLoanFundTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_fund_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('loan_id')->after('id');
            $table->unsignedBigInteger('collection_transaction_id')->nullable()->after('loan_id');

            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
            $table->foreign('collection_transaction_id')->references('id')->on('collection_transactions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loan_fund_transactions', function (Blueprint $table) {
            $table->dropForeign(['loan_id']);
            $table->dropForeign(['collection_transaction_id']);
            $table->dropColumn('loan_id', 'collection_transaction_id');
        });
    }
}
