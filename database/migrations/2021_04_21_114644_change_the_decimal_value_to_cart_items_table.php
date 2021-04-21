<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToCartItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->decimal('cost', 16, 4)->nullable()->change();
            $table->decimal('price', 16, 4)->nullable()->change();
            $table->decimal('gross_profit', 16, 4)->nullable()->change();
            $table->decimal('cost_of_sales', 16, 4)->nullable()->change();
            $table->decimal('discount', 16, 4)->default(0.00)->change();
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
            $table->decimal('cost', 16, 2)->nullable()->change();
            $table->decimal('price', 16, 2)->nullable()->change();
            $table->decimal('gross_profit', 16, 2)->nullable()->change();
            $table->decimal('cost_of_sales', 16, 2)->nullable()->change();
            $table->decimal('discount', 16, 2)->default(0.00)->change();
        });
    }
}
