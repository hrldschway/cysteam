<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBatchingColumnsToReceiptEntryInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipt_entry_inventories', function (Blueprint $table) {
            $table->integer('batch', false, true)->nullable()->after('purchase_order_item_id');
            $table->date('received_at')->nullable()->after('purchase_date');
            $table->boolean('has_inventory')->default(false)->after('is_free');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipt_entry_inventories', function (Blueprint $table) {
            $table->dropColumn('batch', 'received_at', 'has_inventory');
        });
    }
}
