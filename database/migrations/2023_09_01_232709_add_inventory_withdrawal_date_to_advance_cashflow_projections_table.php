<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInventoryWithdrawalDateToAdvanceCashflowProjectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('advance_cashflow_projections', function (Blueprint $table) {
            $table->date('inventory_withdrawal_date')->nullable()->after('date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('advance_cashflow_projections', function (Blueprint $table) {
            $table->dropColumn('inventory_withdrawal_date');
        });
    }
}
