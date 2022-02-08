<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropPayslipIdToDateTimeRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('date_time_records', function (Blueprint $table) {
            $table->dropForeign('date_time_records_payslip_id_foreign');
            $table->dropColumn('payslip_id');
            
            $table->unsignedBigInteger('employee_id')->nullable()->after('end_at');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->date('date_at')->nullable()->after('employee_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('date_time_records', function (Blueprint $table) {
            $table->foreign('payslip_id')->references('id')->on('payslips')->onDelete('cascade');
            $table->unsignedBigInteger('payslip_id')->nullable()->after('end_at');

            $table->dropForeign('date_time_records_employee_id_foreign');
            $table->dropColumn('employee_id');
            $table->dropColumn('date_at');
        });
    }
}
