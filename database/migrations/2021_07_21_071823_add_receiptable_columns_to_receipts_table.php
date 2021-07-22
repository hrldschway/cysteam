<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReceiptableColumnsToReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->unsignedBigInteger('receipt_id')->nullable()->after('cart_id');
            $table->string('receipt_type')->nullable()->after('receipt_id');
            $table->index(['receipt_id', 'receipt_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropIndex(['receipt_id', 'receipt_type']);
            $table->dropColumn('receipt_id');
            $table->dropColumn('receipt_type');
        });
    }
}
