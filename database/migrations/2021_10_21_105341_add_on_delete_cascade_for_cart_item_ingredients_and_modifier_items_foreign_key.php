<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOnDeleteCascadeForCartItemIngredientsAndModifierItemsForeignKey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cart_item_item_ingredients', function (Blueprint $table) {
            $table->dropForeign(['cart_item_id']);
            $table->dropForeign(['item_ingredient_id']);
            
            $table->foreign('cart_item_id')->references('id')->on('cart_items')->onDelete('cascade');
            $table->foreign('item_ingredient_id')->references('id')->on('item_ingredients')->onDelete('cascade');
        });

        Schema::table('cart_item_modifier_items', function (Blueprint $table) {
            $table->dropForeign(['cart_item_id']);
            $table->dropForeign(['modifier_item_id']);
            
            $table->foreign('cart_item_id')->references('id')->on('cart_items')->onDelete('cascade');
            $table->foreign('modifier_item_id')->references('id')->on('modifier_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cart_item_item_ingredients', function (Blueprint $table) {
            $table->dropForeign(['cart_item_id']);
            $table->dropForeign(['item_ingredient_id']);
            
            $table->foreign('cart_item_id')->references('id')->on('cart_items');
            $table->foreign('item_ingredient_id')->references('id')->on('item_ingredients');
        });

        Schema::table('cart_item_modifier_items', function (Blueprint $table) {
            $table->dropForeign(['cart_item_id']);
            $table->dropForeign(['modifier_item_id']);
            
            $table->foreign('cart_item_id')->references('id')->on('cart_items');
            $table->foreign('modifier_item_id')->references('id')->on('modifier_items');
        });
    }
}
