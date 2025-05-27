<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeTheLoanIdNullableToLoanFundTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_fund_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('loan_id')->nullable()->change();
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
            $table->unsignedBigInteger('loan_id')->nullable()->change();
        });
    }
}
