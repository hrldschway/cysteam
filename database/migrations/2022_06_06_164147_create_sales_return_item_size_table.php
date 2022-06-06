<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesReturnItemSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_return_item_size', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_return_item_id')->constrained();
            $table->foreignId('size_id')->constrained();
            $table->unsignedInteger('total', 16,3)->default(1);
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
        Schema::dropIfExists('sales_return_item_size');
    }
}
