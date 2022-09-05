<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCollectionGroupIdToCollectionTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('collection_group_id')->after('collection_id')->nullable();

            $table->foreign('collection_group_id')->references('id')->on('collection_groups');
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
            $table->dropForeign(['collection_group_id']);
            $table->dropColumn('collection_group_id');
        });
    }
}
