<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSupplierProductsToSupplierItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('supplier_products', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropForeign(['supplier_id']);
        });

        Schema::rename('supplier_products', 'supplier_items');

        Schema::table('supplier_items', function (Blueprint $table) {
            $table->unsignedBigInteger('medicine_id')->after('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->foreign('medicine_id')->references('id')->on('medicines');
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
            $table->dropForeign(['supplier_id']);
            $table->dropForeign(['medicine_id']);
            $table->dropColumn('medicine_id');
        });

        Schema::rename('supplier_items', 'supplier_products');

        Schema::table('supplier_products', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
         });
    }
}
