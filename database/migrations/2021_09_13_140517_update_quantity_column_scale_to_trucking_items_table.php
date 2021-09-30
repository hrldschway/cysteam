<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQuantityColumnScaleToTruckingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trucking_items', function (Blueprint $table) {
            $table->decimal('quantity', 16, 3)->change();
            $table->decimal('actual_quantity', 16, 3)->change();
            $table->decimal('ending_inventory', 16, 3)->change();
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
            $table->decimal('quantity', 8, 2)->change();
            $table->decimal('actual_quantity', 16, 2)->change();
            $table->decimal('ending_inventory', 16, 2)->change();
        });
    }
}
