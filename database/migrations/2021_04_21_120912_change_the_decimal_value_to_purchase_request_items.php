<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToPurchaseRequestItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->decimal('price', 16, 4)->nullable()->change();
            $table->decimal('discount', 16, 4)->default(0.00)->change();
            $table->decimal('discounted_price', 16, 4)->default(0.00)->change();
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
            $table->decimal('price', 16, 2)->nullable()->change();
            $table->decimal('discount', 16, 2)->default(0.00)->change();
            $table->decimal('discounted_price', 16, 2)->default(0.00)->change();
        });
    }
}
