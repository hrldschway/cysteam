<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalespersonItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salesperson_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('salesperson_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('salesperson_customer_category_id')->nullable();
            $table->decimal('price', 16, 2)->default(0);
            $table->timestamps();

            $table->foreign('salesperson_id')->references('id')->on('salespersons')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('salesperson_customer_category_id')->references('id')->on('salesperson_customer_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salesperson_items');
    }
}
