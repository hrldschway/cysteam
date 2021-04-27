<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierItemDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_item_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supplier_item_id');
            $table->decimal('discount', 16, 2);
            $table->boolean('is_percentage')->default(1);
            $table->string('description');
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
        Schema::dropIfExists('supplier_item_discounts');
    }
}
