<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdjustmentRequestItemSizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adjustment_request_item_size', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adjustment_request_item_id')->constrained('adjustment_request_items');
            $table->foreignId('size_id')->constrained('sizes');
            $table->unsignedInteger('total')->default(0);
            $table->decimal('acquired_quantity', 16, 2)->default(0);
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
        Schema::dropIfExists('adjustment_request_item_size');
    }
}
