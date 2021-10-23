<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemVariantIdToItemIngredientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_ingredients', function (Blueprint $table) {
            $table->foreignId('item_variant_id')->nullable()->after('id');
            $table->foreign('item_variant_id')->references('id')->on('item_variants');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('item_ingredients', function (Blueprint $table) {
            $table->dropForeign('item_ingredients_item_variant_id_foreign');
            $table->dropColumn('item_variant_id');
        });
    }
}
