<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUnitOfMeasurementColumnToItemIngredientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_ingredients', function (Blueprint $table) {
            $table->string('unit_of_measurement')->nullable()->change();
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
            $table->string('unit_of_measurement')->nullable(false)->change();
        });
    }
}
