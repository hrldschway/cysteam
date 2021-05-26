<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropCollectionIdInPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropColumn('collection_id');

            $table->unsignedBigInteger('collection_transaction_id')->nullable()->after('change');
            $table->foreign('collection_transaction_id')->references('id')->on('collection_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('collection_id')->nullable()->after('user_id');

            $table->foreign('collection_id')->references('id')->on('collections');

            $table->dropForeign(['collection_transaction_id']);
            $table->dropColumn('collection_transaction_id');
        });
    }
}
