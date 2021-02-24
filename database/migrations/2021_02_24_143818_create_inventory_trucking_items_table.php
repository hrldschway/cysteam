<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTruckingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_trucking_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trucking_item_id');
            $table->unsignedBigInteger('inventory_id');
            $table->decimal('quantity');
            $table->timestamps();

            $table->foreign('trucking_item_id')->references('id')->on('trucking_items')->onDelete('cascade');
            $table->foreign('inventory_id')->references('id')->on('inventories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_trucking_items');
    }
}
