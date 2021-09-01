<?php

use App\Enums\InventoryState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpiredInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expired_inventories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('purchase_order_item_id')->nullable()->constrained('purchase_order_items');
            $table->decimal('purchase_price');
            $table->unsignedInteger('quantity');
            $table->string('trade_type')->nullable();
            $table->foreignId('warehouse_id')->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('state')->default(InventoryState::EXPIRED);
            $table->string('lot_number')->nullable();
            $table->date('expiration_date')->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('purchase_order_item_id')->references('id')->on('purchase_order_items')->onDelete('cascade');
            $table->foreign('warehouse_id')->references('id')->on('warehouses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('expired_inventories');
    }
}
