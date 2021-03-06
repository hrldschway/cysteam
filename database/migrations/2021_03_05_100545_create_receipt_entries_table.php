<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id');
            $table->foreignId('purchase_order_item_id');
            $table->decimal('received_quantity', 16, 2);
            $table->decimal('balance', 16, 2);
            $table->decimal('cost_per_unit', 16, 2);
            $table->decimal('total_cost', 16, 2);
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
        Schema::dropIfExists('receipt_entries');
    }
}
