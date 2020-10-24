<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAgencyProjectPurchaseOrderTable extends Migration
{
    /**
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('agency_project_purchase_order');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('agency_project_purchase_order', function (Blueprint $table) {
            $table->unsignedBigInteger('agency_project_id');
            $table->unsignedBigInteger('purchase_order_id');
            $table->timestamps();

            $table->primary(['agency_project_id', 'purchase_order_id'], 'agency_project_id_purchase_order_id_primary');
            $table->foreign('agency_project_id')->references('id')->on('agency_projects')->onDelete('cascade');
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
        });
    }
}
