<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateItemIdForeignKeyToSupplierItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('supplier_items', function (Blueprint $table) {
            $table->dropIndex('supplier_items_medicine_id_foreign');
            $table->foreign('item_id')->references('id')->on('items')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('supplier_items', function (Blueprint $table) {
            $table->index('item_id', 'supplier_items_medicine_id_foreign');
            $table->dropForeign('supplier_items_item_id_foreign');
        });
    }
}
