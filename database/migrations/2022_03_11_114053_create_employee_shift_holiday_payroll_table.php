<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeShiftHolidayPayrollTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_shift_holiday_payroll', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_shift_holiday_id');
            $table->unsignedBigInteger('payroll_id');
            $table->date('date');
            $table->timestamps();

            $table->primary(['employee_shift_holiday_id', 'payroll_id'], 'employee_shift_holiday_id_payroll_id_primary');
            $table->foreign('employee_shift_holiday_id')->references('id')->on('employee_shift_holidays')->onDelete('cascade');
            $table->foreign('payroll_id')->references('id')->on('payrolls')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_shift_holiday_payroll');
    }
}
