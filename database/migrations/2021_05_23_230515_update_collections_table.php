<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('is_paid');

            $table->renameColumn('collect_id', 'source_id');
            $table->renameColumn('collect_type', 'source_type');

            $table->string('type');
        });

        Schema::rename('collections', 'collection_transactions');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('collection_transactions', 'collections');
        Schema::table('collections', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->boolean('is_paid')->default(0);

            $table->renameColumn('source_id', 'collect_id');
            $table->renameColumn('source_type', 'collect_type');
            $table->dropColumn('type');
        });
    }
}
