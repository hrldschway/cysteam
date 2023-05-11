<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnsToChartOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->boolean('is_locked')->default(0)->after('code');
            $table->dropColumn('financial_statement_classification', 'notes_classification', 'category', 'account_number');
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
            $table->enum('category', ['BS', 'IS'])->after('account_type');
            $table->string('account_number')->after('category');
            $table->string('financial_statement_classification')->after('category');
            $table->string('notes_classification')->after('financial_statement_classification');
            $table->dropColumn('is_locked');
        });
    }
}
