<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvoiceNumberColumnToPayableTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('invoice_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->dropColumn('invoice_number');
        });
    }
}
