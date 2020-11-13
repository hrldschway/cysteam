<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCostPriceGrossProfitInCartItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->decimal('cost')->nullable()->after('quantity');
            $table->decimal('price')->nullable()->after('cost');
            $table->decimal('gross_profit')->nullable()->after('price');
            $table->decimal('cost_of_sales')->nullable()->after('gross_profit');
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
            $table->dropColumn('cost');
            $table->dropColumn('price');
            $table->dropColumn('gross_profit');
            $table->dropColumn('cost_of_sales');
        });
    }
}
