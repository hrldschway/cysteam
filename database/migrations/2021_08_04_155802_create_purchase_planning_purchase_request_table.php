<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasePlanningPurchaseRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_planning_purchase_request', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_planning_id');
            $table->unsignedBigInteger('purchase_request_id');
            $table->timestamps();

            $table->primary(['purchase_planning_id', 'purchase_request_id'], 'purchase_planning_id_purchase_request_id_primary');
            $table->foreign('purchase_planning_id')->references('id')->on('purchase_plannings')->onDelete('cascade');
            $table->foreign('purchase_request_id')->references('id')->on('purchase_requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_planning_purchase_request');
    }
}
