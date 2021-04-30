<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalPurchaseDiscountInPurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->decimal('total_item_amount', 16, 2)->after('state')->default(0);
            $table->decimal('total_item_discount', 16, 2)->after('total_item_amount')->default(0);
            $table->decimal('total_amount_discount', 16, 2)->after('total_item_discount')->default(0);
            $table->decimal('total_amount', 16, 2)->after('total_amount_discount')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('total_item_amount');
            $table->dropColumn('total_item_discount');
            $table->dropColumn('total_amount_discount');
            $table->dropColumn('total_amount');
        });
    }
}
