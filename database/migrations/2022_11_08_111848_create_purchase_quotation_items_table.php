<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseQuotationItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_quotation_id');
            $table->foreignId('item_id');
            $table->foreignId('size_id')->nullable();
            $table->decimal('quantity', 16, 2)->nullable();
            $table->decimal('unit_price', 16, 2)->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('purchase_quotation_id')->references('id')->on('purchase_quotations');
            $table->foreign('item_id')->references('id')->on('items');
            $table->foreign('size_id')->references('id')->on('sizes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_quotation_items');
    }
}
