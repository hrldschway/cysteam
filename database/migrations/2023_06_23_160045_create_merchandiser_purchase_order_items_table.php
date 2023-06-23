<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchandiserPurchaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchandiser_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchandiser_purchase_order_id');
            $table->unsignedBigInteger('merchandiser_customer_item_id');
            $table->decimal('suggested_quantity', 16, 3)->default(0);
            $table->decimal('approved_quantity', 16, 3)->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('merchandiser_purchase_order_id', 'fk_mpoi_mpo_foreign')
                ->references('id')->on('merchandiser_purchase_orders')->onDelete('cascade');
            $table->foreign('merchandiser_customer_item_id', 'fk_mpoi_mci_foreign')
                ->references('id')->on('merchandiser_customer_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchandiser_purchase_order_items');
    }
}
