<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
    
class CreateAdjustmentRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('adjustment_request_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('adjustment_request_id');
            $table->unsignedBigInteger('item_id');
            $table->string('item_type');
            $table->decimal('price', 16, 2);
            $table->decimal('quantity', 16, 2);
            $table->decimal('amount', 16, 2);
            $table->text('description');
            $table->timestamps();

            $table->foreign('adjustment_request_id')->references('id')->on('adjustment_requests')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adjustment_request_items');
    }
}
