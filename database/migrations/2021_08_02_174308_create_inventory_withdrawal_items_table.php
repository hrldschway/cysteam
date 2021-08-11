<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryWithdrawalItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_withdrawal_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_withdrawal_id');
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity', 16, 2);
            $table->timestamps();

            $table->foreign('inventory_withdrawal_id')->references('id')->on('inventory_withdrawals')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_withdrawal_items');
    }
}
