<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\CartState;
use App\Enums\ModeOfPayment;

class CreateCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('description')->nullable();
            $table->string('payment_type')->default(ModeOfPayment::CASH);
            $table->decimal('cash')->nullable();
            $table->decimal('change')->nullable();
            $table->decimal('discount')->nullable();
            $table->decimal('gross_sales')->nullable();
            $table->decimal('vatable_sales')->nullable();
            $table->decimal('vat_amount')->nullable();
            $table->string('state')->default(CartState::DRAFT);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
