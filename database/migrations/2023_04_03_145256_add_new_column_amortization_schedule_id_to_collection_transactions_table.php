<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnAmortizationScheduleIdToCollectionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('amortization_schedule_id')->nullable()->after('loan_id');

            $table->foreign('amortization_schedule_id')->references('id')->on('amortization_schedules')->onDelete('cascade');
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
            $table->dropForeign('collection_transactions_amortization_schedule_id_foreign');
            $table->dropColumn('amortization_schedule_id');
        });
    }
}
