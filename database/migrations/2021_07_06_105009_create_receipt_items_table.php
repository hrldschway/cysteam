<?php

use App\Enums\CartItemState;
use App\Enums\UnitOfMeasurement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('receipts');
            $table->foreignId('booking_item_id')->constrained('booking_items');
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('size_quantity')->default(0);
            $table->decimal('quantity', 16, 2)->default(0);
            $table->string('unit_of_measurement')->default(UnitOfMeasurement::PIECE);
            $table->decimal('cost', 16, 2)->default(0);
            $table->decimal('price', 16, 2)->default(0);
            $table->decimal('gross_profit', 16, 2)->default(0);
            $table->decimal('item_discount', 16, 2)->default(0);
            $table->boolean('is_item_discount_percentage')->default(false);
            $table->decimal('cost_of_sales', 16, 2)->default(0);
            $table->decimal('discount', 16, 2)->default(0);
            $table->decimal('total_amount', 16, 2)->default(0);
            $table->string('state')->default(CartItemState::COMPLETED);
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
        Schema::dropIfExists('receipt_items');
    }
}
