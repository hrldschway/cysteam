<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryWithdrawalInventoryWithdrawalGroupTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_withdrawal_inventory_withdrawal_group', function (Blueprint $table) {
            $table->unsignedBigInteger('inventory_withdrawal_group_id');
            $table->unsignedBigInteger('inventory_withdrawal_id');
            $table->timestamps();

            $table->primary(['inventory_withdrawal_group_id', 'inventory_withdrawal_id'], 'inventory_withdrawal_group_id_inventory_withdrawal_id_primary');
            $table->foreign('inventory_withdrawal_group_id', 'iwg_foreign')->references('id')->on('inventory_withdrawal_groups')->onDelete('cascade');
            $table->foreign('inventory_withdrawal_id', 'iw_foreign')->references('id')->on('inventory_withdrawals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_withdrawal_inventory_withdrawal_group');
    }
}
