<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseDiscountSummariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_discount_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedBigInteger('supplier_item_discount_id')->nullable();
            $table->unsignedBigInteger('supplier_discount_id')->nullable();
            $table->boolean('is_item_discount')->nullable();
            $table->decimal('total_discount', 16, 2);
            $table->timestamps();

            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders')->onDelete('cascade');
            $table->foreign('supplier_item_discount_id')->references('id')->on('supplier_item_discounts')->onDelete('cascade');
            $table->foreign('supplier_discount_id')->references('id')->on('supplier_discounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_discount_summaries');
    }
}
