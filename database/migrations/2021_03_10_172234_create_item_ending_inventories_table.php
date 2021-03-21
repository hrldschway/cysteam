<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemEndingInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_ending_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id');
            $table->foreignId('ending_inventory_id');
            $table->decimal('beginning_inventory', 16, 2);
            $table->decimal('purchase', 16, 2);
            $table->decimal('sales_return', 16, 2);
            $table->decimal('inventory_adjustment', 16, 2);
            $table->decimal('item_sold', 16, 2);
            $table->decimal('ending_inventory', 16, 2);
            $table->decimal('cost_per_unit', 16, 2);
            $table->decimal('cost_of_sales', 16, 2);
            $table->decimal('cost_ending_inventory', 16, 2);
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('ending_inventory_id')->references('id')->on('ending_inventories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('item_ending_inventories');
    }
}
