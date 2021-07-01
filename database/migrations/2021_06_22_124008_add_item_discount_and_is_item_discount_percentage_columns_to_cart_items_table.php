<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemDiscountAndIsItemDiscountPercentageColumnsToCartItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->tinyInteger('item_discount')->default(0)->after('cost_of_sales');
            $table->boolean('is_item_discount_percentage')->default(false)->after('item_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn('item_discount', 'is_item_discount_percentage');
        });
    }
}
