<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveDiscountRateAndAddIsPercentageColumnToPricingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pricing_items', function (Blueprint $table) {
            $table->dropColumn('discount_rate');
            $table->boolean('is_percentage')->nullable()->default(false)->after('discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pricing_items', function (Blueprint $table) {
            $table->dropColumn('is_percentage');
            $table->decimal('discount_rate', 16, 2)->nullable()->default(0)->after('discount');
        });
    }
}
