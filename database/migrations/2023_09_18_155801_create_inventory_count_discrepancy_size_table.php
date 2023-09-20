<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryCountDiscrepancySizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_count_discrepancy_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('size_id');
            $table->unsignedBigInteger('inventory_count_discrepancy_id');
            $table->unsignedInteger('total')->default(1);
            $table->timestamps();

            $table->foreign('inventory_count_discrepancy_id', 'fk_icd_icds_foreign')
                ->references('id')->on('inventory_count_discrepancies')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_count_discrepancy_size');
    }
}
