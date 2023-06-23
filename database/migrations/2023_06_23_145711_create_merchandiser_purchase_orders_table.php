<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchandiserPurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchandiser_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchandiser_id');
            $table->unsignedBigInteger('customer_id');
            $table->string('reference')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('remarks')->nullable();
            $table->decimal('total', 16, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('merchandiser_id')->references('id')->on('merchandisers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchandiser_purchase_orders');
    }
}
