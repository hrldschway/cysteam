<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQuantityColumnScaleToInventoryTruckingItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_trucking_item', function (Blueprint $table) {
            $table->decimal('quantity', 16, 3)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_trucking_item', function (Blueprint $table) {
            $table->decimal('quantity', 8, 2)->change();
        });
    }
}
