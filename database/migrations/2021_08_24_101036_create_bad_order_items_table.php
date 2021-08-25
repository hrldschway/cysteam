<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBadOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bad_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bad_order_id');
            $table->unsignedBigInteger('item_id');
            $table->decimal('quantity', 16, 2);
            $table->decimal('price', 16, 2);
            $table->decimal('amount', 16, 2)->nullable();
            $table->timestamps();

            $table->foreign('bad_order_id')->references('id')->on('bad_orders')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bad_order_items');
    }
}
