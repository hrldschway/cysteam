<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGrossPayAndTotalDeductionsColumnsToPayslipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->decimal('gross_pay', 16, 2)->nullable()->after('amount');
            $table->decimal('total_deductions', 16, 2)->nullable()->after('gross_pay');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->dropColumn('gross_pay');
            $table->dropColumn('total_deductions');
        });
    }
}
