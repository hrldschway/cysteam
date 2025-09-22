<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCancelledAtToCollectionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('updated_at');
        });

        // Update existing cancelled transactions to have cancelled_at set to their updated_at
        DB::statement("
            UPDATE collection_transactions 
            SET cancelled_at = updated_at 
            WHERE type = 'cancel' AND cancelled_at IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->dropColumn('cancelled_at');
        });
    }
}
