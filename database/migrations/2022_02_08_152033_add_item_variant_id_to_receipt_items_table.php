<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddItemVariantIdToReceiptItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipt_items', function (Blueprint $table) {
            $table->unsignedBigInteger('item_variant_id')->after('item_id')->nullable();
            $table->foreign('item_variant_id')->references('id')->on('item_variants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipt_items', function (Blueprint $table) {
            $table->dropForeign('receipt_items_item_variant_id_foreign');
            $table->dropColumn('item_variant_id');
        });
    }
}
