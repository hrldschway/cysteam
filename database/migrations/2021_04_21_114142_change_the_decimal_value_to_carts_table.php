<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->decimal('cash', 16, 4)->nullable()->change();
            $table->decimal('change', 16, 4)->nullable()->change();
            $table->decimal('discount', 16, 4)->nullable()->change();
            $table->decimal('delivery_charge', 16, 4)->default(0.00)->change();
            $table->decimal('vatable_sales', 16, 4)->nullable()->change();
            $table->decimal('vat_amount', 16, 4)->nullable()->change();
            $table->decimal('total_sales', 16, 4)->default(0.00)->change();
            $table->decimal('net_amount', 16, 4)->default(0.00)->change();
            $table->decimal('gross_profit', 16, 4)->nullable()->change();
            $table->decimal('cost_of_sales', 16, 4)->nullable()->change();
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
            $table->decimal('cash', 16, 2)->nullable()->change();
            $table->decimal('change', 16, 2)->nullable()->change();
            $table->decimal('discount', 16, 2)->nullable()->change();
            $table->decimal('delivery_charge', 16, 2)->default(0.00)->change();
            $table->decimal('vatable_sales', 16, 2)->nullable()->change();
            $table->decimal('vat_amount', 16, 2)->nullable()->change();
            $table->decimal('total_sales', 16, 2)->default(0.00)->change();
            $table->decimal('net_amount', 16, 2)->default(0.00)->change();
            $table->decimal('gross_profit', 16, 2)->nullable()->change();
            $table->decimal('cost_of_sales', 16, 2)->nullable()->change();
        });
    }
}
