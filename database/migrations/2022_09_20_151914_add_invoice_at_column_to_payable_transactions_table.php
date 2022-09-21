<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInvoiceAtColumnToPayableTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->date('invoice_at')->nullable()->after('due_date_at');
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
            $table->dropColumn('invoice_at');
        });
    }
}
