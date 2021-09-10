<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeBenefitPayslipTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_benefit_payslip', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_benefit_id');
            $table->unsignedBigInteger('payslip_id');
            $table->timestamps();

            $table->primary(['employee_benefit_id', 'payslip_id'], 'employee_benefit_id_payslip_id_primary');
            $table->foreign('employee_benefit_id')->references('id')->on('employee_benefits')->onDelete('cascade');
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
        Schema::dropIfExists('employee_benefit_payslip');
    }
}
