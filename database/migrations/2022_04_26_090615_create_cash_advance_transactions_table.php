<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashAdvanceTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cash_advance_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_advance_id');
            $table->unsignedBigInteger('payslip_id')->nullable();
            $table->string('transaction_type');
            $table->decimal('amount', 16, 2);
            $table->date('date');
            $table->timestamps();

            $table->foreign('cash_advance_id')->references('id')->on('cash_advances')->onDelete('cascade');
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
        Schema::dropIfExists('cash_advance_transactions');
    }
}
