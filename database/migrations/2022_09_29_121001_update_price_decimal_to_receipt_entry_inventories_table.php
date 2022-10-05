<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePriceDecimalToReceiptEntryInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipt_entry_inventories', function (Blueprint $table) {
          $table->decimal('purchase_price', 16, 3)->change();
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
          $table->decimal('purchase_price', 16, 2)->change();
        });
    }
}
