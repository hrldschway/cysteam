<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchandiserCustomerItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchandiser_customer_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchandiser_customer_id');
            $table->unsignedBigInteger('item_id');
            $table->decimal('customer_price', 16, 2)->default(0);
            $table->decimal('stocks', 16, 2)->default(0);
            $table->decimal('inventory_level', 16, 2)->default(0);
            $table->date('received_stocks_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('merchandiser_customer_id')->references('id')->on('merchandiser_customers')->onDelete('cascade');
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
        Schema::dropIfExists('merchandiser_customer_items');
    }
}
