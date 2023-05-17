<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChartOfAccountIdToItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('income_coa_id')->nullable()->after('id');
            $table->unsignedBigInteger('inventory_coa_id')->nullable()->after('income_coa_id');
            $table->unsignedBigInteger('expense_coa_id')->nullable()->after('inventory_coa_id');

            $table->foreign('income_coa_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
            $table->foreign('inventory_coa_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
            $table->foreign('expense_coa_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropForeign(['income_coa_id']);
            $table->dropForeign(['inventory_coa_id']);
            $table->dropForeign(['expense_coa_id']);
            $table->dropColumn('income_coa_id');
            $table->dropColumn('inventory_coa_id');
            $table->dropColumn('expense_coa_id');
        });
    }
}
