<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollateralLandTitlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('collateral_land_titles', function (Blueprint $table) {
            $table->id();
			$table->string('owner');
			$table->string('title_number');
			$table->string('lot_area');
			$table->string('location');
			$table->string('zonal_valuation');
			$table->date('market_value');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('collateral_land_titles');
    }
}
