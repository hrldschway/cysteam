<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashAdvanceTransactionPayslipTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cash_advance_transaction_payslip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_advance_transaction_id');
            $table->foreignId('payslip_id');
            $table->decimal('amount', 16, 2);
            $table->timestamps();

            $table->foreign('cash_advance_transaction_id', 'cash_advance_payslip_foreign')->references('id')->on('cash_advance_transactions')->onDelete('cascade');
            $table->foreign('payslip_id')->references('id')->on('payslips')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cash_advance_transaction_payslip');
    }
}
