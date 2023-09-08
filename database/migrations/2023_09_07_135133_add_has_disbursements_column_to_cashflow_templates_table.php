<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHasDisbursementsColumnToCashflowTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cashflow_templates', function (Blueprint $table) {
            $table->boolean('has_disbursements')->default(0)->after('has_payable_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cashflow_templates', function (Blueprint $table) {
            $table->dropColumn('has_disbursements');
        });
    }
}
