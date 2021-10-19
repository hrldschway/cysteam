<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemIdToFloatingInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('floating_inventories', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')->after('cart_item_id')->nullable();
            $table->after('quantity', function ($table) {
                $table->boolean('is_item_ingredient')->default(0);
                $table->boolean('is_modifier_item')->default(0);
            });

            $table->foreign('item_id')->references('id')->on('items');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('floating_inventories', function (Blueprint $table) {
            $table->dropForeign(['item_id']);
            $table->dropColumn('item_id');
            $table->dropColumn('is_item_ingredient');
            $table->dropColumn('is_modifier_item');
        });
    }
}
