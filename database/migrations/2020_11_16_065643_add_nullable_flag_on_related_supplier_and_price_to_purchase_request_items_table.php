<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNullableFlagOnRelatedSupplierAndPriceToPurchaseRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->after('purchase_request_id')->change();
            $table->decimal('price')->nullable()->after('quantity')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_request_items', function (Blueprint $table) {
            $table->foreignId('supplier_id')->after('purchase_request_id')->change();
            $table->decimal('price')->after('quantity')->change();
        });
    }
}
