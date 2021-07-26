<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateChartOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->after('parent_id', function ($table) {
                $table->string('account_type')->nullable();
                $table->string('financial_statement_classification')->nullable();
                $table->string('notes_classification')->nullable();
                $table->string('account_number')->nullable();
                $table->string('module')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropColumn(['account_type']);
            $table->dropColumn(['financial_statement_classification']);
            $table->dropColumn(['notes_classification']);
            $table->dropColumn(['account_number']);
            $table->dropColumn(['module']);
        });
    }
}
