<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountColumnsToPurchaseRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_rate')->default(0)->after('price');
            $table->decimal('discount')->default(0)->after('discount_rate');
            $table->decimal('discounted_price')->default(0)->after('discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->dropColumn('discount_rate');
            $table->dropColumn('discount');
            $table->dropColumn('discounted_price');
        });
    }
}
