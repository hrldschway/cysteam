<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemInventoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart_item_inventory', function (Blueprint $table) {
            $table->unsignedBigInteger('cart_item_id');
            $table->unsignedBigInteger('inventory_id');
            $table->unsignedInteger('quantity');
            $table->timestamps();

            $table->primary(['cart_item_id', 'inventory_id'], 'cart_item_id_inventory_id_primary');
            $table->foreign('cart_item_id')->references('id')->on('cart_items')->onDelete('cascade');
            $table->foreign('inventory_id')->references('id')->on('inventories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cart_item_inventory');
    }
}
