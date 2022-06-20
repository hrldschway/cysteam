<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePayslipAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslip_adjustments', function (Blueprint $table) {
            $table->unsignedBigInteger('reference_payslip_id')->nullable()->change();
            $table->text('remarks')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payslip_adjustments', function (Blueprint $table) {
            $table->unsignedBigInteger('reference_payslip_id')->nullable(false)->change();
            $table->text('remarks')->nullable()->change();
        });
    }
}
