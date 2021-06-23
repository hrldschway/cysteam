<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierItemHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_item_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_item_id');
            $table->decimal('price', 16 ,2);
            $table->timestamps();

            $table->foreign('supplier_item_id')->references('id')->on('supplier_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('supplier_item_histories');
    }
}
