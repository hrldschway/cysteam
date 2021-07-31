<?php

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\TruckingState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('salesman_id')->nullable()->constrained('users');
            $table->foreignId('driver_id')->nullable()->constrained('users');
            $table->foreignId('customer_id')->nullable()->constrained('customers');
            $table->foreignId('trucking_id')->nullable()->constrained('truckings');
            $table->foreignId('booking_id')->nullable()->constrained('bookings');
            $table->string('reference_number')->nullable();
            $table->string('description')->nullable();
            $table->string('payment_type')->default(CartPaymentType::CASH);
            $table->string('bank')->nullable();
            $table->string('cheque')->nullable();
            $table->decimal('cash', 16, 2)->nullable();
            $table->decimal('change', 16, 2)->nullable();
            $table->decimal('total_item_discount', 16, 2)->nullable();
            $table->decimal('sales_discount', 16, 2)->default(0);
            $table->boolean('is_sales_discount_percentage')->default(false);
            $table->decimal('discount', 16, 2)->default(0);
            $table->decimal('delivery_charge', 16, 2)->default(0);
            $table->decimal('gross_amount', 16, 2)->default(0);
            $table->decimal('vatable_sales', 16, 2)->default(0);
            $table->decimal('vat_amount', 16, 2)->default(0);
            $table->decimal('total_sales', 16, 2)->default(0);
            $table->decimal('gross_profit', 16, 2)->default(0);
            $table->decimal('cost_of_sales', 16, 2)->default(0);
            $table->string('state')->default(CartState::DRAFT);
            $table->string('trucking_state')->default(TruckingState::IN_PROGRESS);
            $table->boolean('is_paid')->default(false);
            $table->string('si_number')->nullable();
            $table->string('dr_number')->nullable();
            $table->string('po_number')->nullable();
            $table->date('receipt_date')->nullable();
            $table->date('due_date_at')->nullable();
            $table->boolean('is_updated')->default(false);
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
        Schema::dropIfExists('receipts');
    }
}
