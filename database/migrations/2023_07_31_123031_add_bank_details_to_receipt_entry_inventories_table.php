<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBankDetailsToReceiptEntryInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipt_entry_inventories', function (Blueprint $table) {
            $table->string('mrr_number')->nullable()->after('batch');
            $table->string('bank')->nullable()->after('mrr_number');
            $table->string('check_number')->nullable()->after('bank');
            $table->string('batch')->nullable()->change();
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
            $table->dropColumn(['mrr_number', 'bank', 'check_number']);
            $table->integer('batch')->default(0)->change();
        });
    }
}
