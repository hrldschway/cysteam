<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateQuantityColumnScaleToInventoryCountDiscrepanciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_count_discrepancies', function (Blueprint $table) {
            $table->decimal('quantity', 16, 3)->change();
            $table->decimal('actual_inventory', 16, 3)->change();
            $table->decimal('discrepancy', 16, 3)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_count_discrepancies', function (Blueprint $table) {
            $table->decimal('quantity', 16, 2)->change();
            $table->decimal('actual_inventory', 16, 2)->change();
            $table->decimal('discrepancy', 16, 2)->change();
        });
    }
}
