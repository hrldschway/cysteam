<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdjustDecimalPlacesOfQuantityColumnInItemIngredientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_ingredients', function (Blueprint $table) {
            $table->decimal('quantity', 16, 4)->change();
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
            $table->decimal('quantity', 16, 2)->change();
        });
    }
}
