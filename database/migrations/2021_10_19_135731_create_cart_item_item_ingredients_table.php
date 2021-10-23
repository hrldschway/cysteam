<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemItemIngredientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart_item_item_ingredients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_item_id');
            $table->unsignedBigInteger('item_ingredient_id');
            $table->decimal('cost', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('cart_item_id')->references('id')->on('cart_items');
            $table->foreign('item_ingredient_id')->references('id')->on('item_ingredients');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cart_item_item_ingredients');
    }
}
