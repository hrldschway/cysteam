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
            $table->decimal('price', 8, 2)->nullable()->after('quantity')->change();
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
            $table->foreignId('supplier_id')->nullable()->default(0)->after('purchase_request_id')->change();
            $table->decimal('price', 8, 2)->nullable()->default(0)->after('quantity')->change();
        });
    }
}
