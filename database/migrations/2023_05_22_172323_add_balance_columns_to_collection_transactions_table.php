<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBalanceColumnsToCollectionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->decimal('principal_balance', 16, 2)->default(0);
            $table->decimal('interest_balance', 16, 2)->default(0);
            $table->decimal('vat_balance', 16, 2)->default(0);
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
            $table->dropColumn(['principal_balance', 'interest_balance', 'vat_balance']);
        });
    }
}
