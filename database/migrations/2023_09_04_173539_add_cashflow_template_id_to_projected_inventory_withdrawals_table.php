<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCashflowTemplateIdToProjectedInventoryWithdrawalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('projected_inventory_withdrawals', function (Blueprint $table) {
            $table->unsignedBigInteger('cashflow_template_id')->nullable()->after('id');

            $table->foreign('cashflow_template_id')->references('id')->on('cashflow_templates')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('projected_inventory_withdrawals', function (Blueprint $table) {
            $table->dropForeign(['cashflow_template_id']);
            $table->dropColumn('cashflow_template_id');
        });
    }
}
