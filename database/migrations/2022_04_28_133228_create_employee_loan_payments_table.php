<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeLoanPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_loan_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_loan_id');
            $table->unsignedBigInteger('payslip_id')->nullable();
            $table->decimal('amount', 16, 2);
            $table->timestamps();

            $table->foreign('employee_loan_id')->references('id')->on('employee_loans')->onDelete('cascade');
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
        Schema::dropIfExists('employee_loan_payments');
    }
}
