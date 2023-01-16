<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryWithdrawalItemSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_withdrawal_item_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inventory_withdrawal_item_id');
            $table->unsignedBigInteger('size_id');
            $table->decimal('total', 16, 2);
            $table->timestamps();

            $table->foreign('inventory_withdrawal_item_id', 'iwi_id_foreign')->references('id')
                ->on('inventory_withdrawal_items')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_withdrawal_item_size');
    }
}
