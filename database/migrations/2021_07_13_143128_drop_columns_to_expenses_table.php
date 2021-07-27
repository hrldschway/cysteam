<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsToExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('amount')->nullable()->change();

            $table->dropColumn('date_expense');
            $table->dropColumn('tax_amount');
            $table->dropColumn('withholding_tax');
            $table->dropColumn('tin_number');
            $table->dropColumn('is_recurring');
            $table->dropColumn('recurring_date');
            $table->dropColumn('recurring_end_at');

            $table->dropForeign(['chart_of_account_id']);
            $table->dropColumn('chart_of_account_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('amount')->nullable(false)->change();
            $table->date('date_expense')->after('amount')->nullable();

            $table->after('date_expense', function ($table) {
                $table->decimal('withholding_tax', 16, 2)->default(0);
                $table->decimal('tax_amount', 16, 2)->default(0);
                $table->string('tin_number')->nullable();
            });
            
            $table->after('tin_number', function ($table) {
                $table->boolean('is_recurring')->default(0);
                $table->string('recurring_date')->nullable();
                $table->date('recurring_end_at')->nullable();
            });

            $table->unsignedBigInteger('chart_of_account_id')->nullable()->after('vendor_id');

            $table->foreign('chart_of_account_id')->references('id')->on('chart_of_accounts');
        });
    }
}
