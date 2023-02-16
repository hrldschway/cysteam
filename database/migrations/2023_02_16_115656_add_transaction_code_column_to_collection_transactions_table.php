<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransactionCodeColumnToCollectionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->string('transaction_code')->nullable()->after('extra_parameter');
            $table->string('payment_type')->nullable()->after('transaction_code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->dropColumn('transaction_code', 'payment_type');
        });
    }
}
