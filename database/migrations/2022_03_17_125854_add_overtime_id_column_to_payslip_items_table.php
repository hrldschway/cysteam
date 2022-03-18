<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOvertimeIdColumnToPayslipItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslip_items', function (Blueprint $table) {
            $table->unsignedBigInteger('overtime_id')->after('employee_shift_holiday_id')->nullable();
            
            $table->foreign('overtime_id')->references('id')->on('overtimes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payslip_items', function (Blueprint $table) {
            $table->dropForeign(['overtime_id']);
            $table->dropColumn('overtime_id');
        });
    }
}
