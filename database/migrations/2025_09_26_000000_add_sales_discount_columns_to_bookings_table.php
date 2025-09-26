<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalesDiscountColumnsToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rate (percentage) or fixed amount depending on is_sales_discount_percentage
            $table->tinyInteger('sales_discount')->default(0)->after('checkout_status');
            $table->boolean('is_sales_discount_percentage')->default(false)->after('sales_discount');
            // Explicit amount to be deducted from total sales (overrides computed amount when set)
            $table->decimal('sales_discount_amount', 16, 2)->nullable()->default(null)->after('is_sales_discount_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['sales_discount', 'is_sales_discount_percentage', 'sales_discount_amount']);
        });
    }
}
