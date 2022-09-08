<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceMarkupPercentageAndPriceMarkupAmountColumnsToBookingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking_items', function (Blueprint $table) {
            $table->decimal('price_markup_percentage')->nullable()->after('price');
            $table->decimal('price_markup_amount')->nullable()->after('price_markup_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booking_items', function (Blueprint $table) {
            $table->dropColumn(['price_markup_percentage', 'price_markup_amount']);
        });
    }
}
