<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToItemEndingInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_ending_inventories', function (Blueprint $table) {
            $table->decimal('beginning_inventory', 16, 4)->change();
            $table->decimal('purchase', 16, 4)->change();
            $table->decimal('sales_return', 16, 4)->change();
            $table->decimal('inventory_adjustment', 16, 4)->change();
            $table->decimal('item_sold', 16, 4)->change();
            $table->decimal('ending_inventory', 16, 4)->change();
            $table->decimal('cost_per_unit', 16, 4)->change();
            $table->decimal('cost_of_sales', 16, 4)->change();
            $table->decimal('cost_ending_inventory', 16, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('item_ending_inventories', function (Blueprint $table) {
            $table->decimal('beginning_inventory', 16, 2)->change();
            $table->decimal('purchase', 16, 2)->change();
            $table->decimal('sales_return', 16, 2)->change();
            $table->decimal('inventory_adjustment', 16, 2)->change();
            $table->decimal('item_sold', 16, 2)->change();
            $table->decimal('ending_inventory', 16, 2)->change();
            $table->decimal('cost_per_unit', 16, 2)->change();
            $table->decimal('cost_of_sales', 16, 2)->change();
            $table->decimal('cost_ending_inventory', 16, 2)->change();
        });
    }
}
