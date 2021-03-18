<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActualQuantityAndEndingInventoryColumnToTruckingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trucking_items', function (Blueprint $table) {
            $table->after('price', function ($table) {
                $table->decimal('actual_quantity', 16, 2)->nullable();
                $table->decimal('ending_inventory', 16, 2)->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trucking_items', function (Blueprint $table) {
            $table->dropColumn('actual_quantity');
            $table->dropColumn('ending_inventory');
        });
    }
}
