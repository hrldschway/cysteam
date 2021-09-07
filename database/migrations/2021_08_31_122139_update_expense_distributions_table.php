<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExpenseDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expense_distributions', function (Blueprint $table) {
            $table->dropForeign(['chart_of_account_id']);
            $table->dropColumn('chart_of_account_id');

            $table->unsignedBigInteger('account_title_id')->nullable()->after('expense_id');
            $table->foreign('account_title_id')->references('id')->on('account_titles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expense_distributions', function (Blueprint $table) {
            $table->unsignedBigInteger('chart_of_account_id')->nullable()->after('expense_id');
            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts')->onDelete('cascade');

            $table->dropForeign(['account_title_id']);
            $table->dropColumn('account_title_id');
        });
    }
}
