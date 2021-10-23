<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTotalColumnScaleToSizeTruckingItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('size_trucking_item', function (Blueprint $table) {
            $table->decimal('total', 16, 3)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('size_trucking_item', function (Blueprint $table) {
            $table->unsignedInteger('total')->change();
        });
    }
}
