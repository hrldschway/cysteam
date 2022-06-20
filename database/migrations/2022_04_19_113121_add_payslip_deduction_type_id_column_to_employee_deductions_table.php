<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPayslipDeductionTypeIdColumnToEmployeeDeductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_deductions', function (Blueprint $table) {
            $table->unsignedBigInteger('payslip_deduction_type_id')->after('employee_id')->nullable();
            $table->string('name')->nullable()->change();

            $table->foreign('payslip_deduction_type_id')->references('id')->on('payslip_deduction_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_deductions', function (Blueprint $table) {
            $table->dropForeign(['payslip_deduction_type_id']);
            $table->dropColumn('payslip_deduction_type_id');
            
            $table->string('name')->change();
        });
    }
}
