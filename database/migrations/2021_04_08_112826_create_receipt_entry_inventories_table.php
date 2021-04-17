<?php

use App\Enums\InventoryState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptEntryInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_entry_inventories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('receipt_entry_id');
            $table->unsignedBigInteger('purchase_order_item_id')->nullable();
            $table->decimal('purchase_price', 16, 2);
            $table->decimal('quantity');
            $table->string('trade_type')->nullable();
            $table->unsignedBigInteger('warehouse_id')->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('lot_number')->nullable();
            $table->date('lot_expiration_date')->nullable();
            $table->string('state')->default(InventoryState::DRAFT); // update when lots is connected. to remove
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('purchase_order_item_id')->references('id')->on('purchase_order_items')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
            $table->foreign('receipt_entry_id')->references('id')->on('receipt_entries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('receipt_entry_inventories');
    }
}
