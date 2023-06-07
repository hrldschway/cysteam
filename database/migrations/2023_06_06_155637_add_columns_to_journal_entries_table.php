<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToJournalEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->date('transaction_date')->after('chart_of_account_id');
            $table->unsignedBigInteger('user_id')->after('transaction_date');
            $table->unsignedBigInteger('source_id')->nullable()->after('user_id');
            $table->string('source_type')->nullable()->after('source_id');
            $table->unsignedBigInteger('partner_id')->after('source_type');
            $table->string('partner_type')->after('partner_id');
            $table->string('description')->after('partner_type');
            $table->dropForeign(['accounting_transaction_id']);
            $table->dropColumn('accounting_transaction_id');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['source_id', 'source_type']);
            $table->index(['partner_id', 'partner_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->unsignedBigInteger('accounting_transaction_id')->after('chart_of_account_id');
            $table->foreign('accounting_transaction_id')->references('id')->on('accounting_transactions');
            $table->dropColumn('transaction_date', 'source_id', 'source_type', 'partner_id', 'partner_type', 'description');
        });
    }
}
