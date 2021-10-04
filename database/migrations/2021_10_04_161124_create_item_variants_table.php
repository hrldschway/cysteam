<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemVariantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_id');
            $table->foreignId('item_id');
            $table->decimal('quantity', 16, 2);
            $table->decimal('price', 16, 2);
            $table->decimal('cost', 16, 2);
            $table->timestamps();

            $table->foreign('variant_id')->references('id')->on('variants');
            $table->foreign('item_id')->references('id')->on('items');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('item_variants');
    }
}
