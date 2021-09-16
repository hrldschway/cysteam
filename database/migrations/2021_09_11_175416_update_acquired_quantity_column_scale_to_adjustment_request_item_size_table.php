<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAcquiredQuantityColumnScaleToAdjustmentRequestItemSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('adjustment_request_item_size', function (Blueprint $table) {
            $table->decimal('acquired_quantity', 16, 3)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('adjustment_request_item_size', function (Blueprint $table) {
            $table->decimal('acquired_quantity', 16, 2)->change();
        });
    }
}
