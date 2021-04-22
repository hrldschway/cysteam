<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountAndIsDiscountRateColumnsToSupplierItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('supplier_items', function (Blueprint $table) {
            $table->decimal('discount', 16, 2)->after('discount_rate');
            $table->tinyInteger('is_discount_rate')->default(true)->after('discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('supplier_items', function (Blueprint $table) {
            $table->dropColumn('discount');
            $table->dropColumn('is_discount_rate');
        });
    }
}
