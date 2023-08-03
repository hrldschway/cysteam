<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchandiserCustomerInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchandiser_customer_inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchandiser_customer_item_id');
            $table->decimal('stocks', 16, 2)->default(0);
            $table->dateTime('inventory_at');
            $table->string('state')->nullable();
            $table->string('remarks')->nullable();
            $table->boolean('is_new_stocks')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('merchandiser_customer_item_id', 'fk_mci_mci_foreign')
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
        Schema::dropIfExists('merchandiser_customer_inventories');
    }
}
