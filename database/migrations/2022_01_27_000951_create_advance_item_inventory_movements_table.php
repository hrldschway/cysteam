<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvanceItemInventoryMovementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advance_item_inventory_movements', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('item_id');
			$table->string('date_filter');
			$table->unsignedBigInteger('cart_id')->nullable();
            $table->timestamps();

			$table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
			$table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advance_item_inventory_movements');
    }
}
