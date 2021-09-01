<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBatchDeliveryTruckingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('batch_delivery_trucking', function (Blueprint $table) {
            $table->unsignedBigInteger('batch_delivery_id');
            $table->unsignedBigInteger('trucking_id');
            $table->timestamps();

            $table->primary(['batch_delivery_id', 'trucking_id'], 'batch_delivery_id_trucking_id_primary');
            $table->foreign('batch_delivery_id')->references('id')->on('batch_deliveries')->onDelete('cascade');
            $table->foreign('trucking_id')->references('id')->on('truckings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('batch_delivery_trucking');
    }
}
