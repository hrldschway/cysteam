<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToInventoryCountDiscrepanciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_count_discrepancies', function (Blueprint $table) {
            $table->decimal('quantity', 16, 4)->change();
            $table->decimal('actual_inventory', 16, 4)->nullable()->change();
            $table->decimal('discrepancy', 16, 4)->nullable()->change();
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
            $table->decimal('actual_inventory', 16, 2)->nullable()->change();
            $table->decimal('discrepancy', 16, 2)->nullable()->change();
        });
    }
}
