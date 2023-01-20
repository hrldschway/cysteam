<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBorrowerIdAndLoanIdToCollectionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('borrower_id')->nullable()->after('collection_group_id');
            $table->unsignedBigInteger('loan_id')->nullable()->after('borrower_id');

            $table->foreign('borrower_id')->references('id')->on('borrowers')->onDelete('cascade');
            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->dropForeign('collection_transactions_borrower_id_foreign');
            $table->dropForeign('collection_transactions_loan_id_foreign');
            $table->dropColumn('borrower_id', 'loan_id');
        });
    }
}
