<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseRequestItemSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_request_item_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_request_item_id');
            $table->unsignedBigInteger('size_id');
            $table->unsignedInteger('total')->default(1);
            $table->timestamps();

            $table->foreign('purchase_request_item_id')->references('id')
                ->on('purchase_request_items')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_request_item_size');
    }
}
