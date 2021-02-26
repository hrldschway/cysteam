<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTruckingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trucking_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('trucking_id');
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity');
            $table->decimal('price');
            $table->timestamps();

            $table->foreign('trucking_id')->references('id')->on('truckings')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trucking_items');
    }
}
