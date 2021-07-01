<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalesDiscountAndIsSalesDiscountPercentageColumnToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->tinyInteger('sales_discount')->default(0)->after('total_item_discount');
            $table->boolean('is_sales_discount_percentage')->default(false)->after('sales_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('sales_discount', 'is_sales_discount_percentage');
        });
    }
}
