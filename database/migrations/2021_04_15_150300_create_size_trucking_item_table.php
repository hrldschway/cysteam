<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSizeTruckingItemTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('size_trucking_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('size_id')->constrained();
            $table->foreignId('trucking_item_id')->constrained();
            $table->unsignedInteger('total')->default(1);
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
        Schema::dropIfExists('size_trucking_item');
    }
}
