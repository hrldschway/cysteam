<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInventoryWithdrawalGroupIdToInventoryWithdrawalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_withdrawals', function (Blueprint $table) {
            $table->unsignedBigInteger('inventory_withdrawal_group_id')->nullable()->after('id');

            $table->foreign('inventory_withdrawal_group_id')->references('id')->on('inventory_withdrawal_groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_withdrawals', function (Blueprint $table) {
            $table->dropForeign('inventory_withdrawals_inventory_withdrawal_group_id_foreign');
            $table->dropColumn('inventory_withdrawal_group_id');
        });
    }
}
