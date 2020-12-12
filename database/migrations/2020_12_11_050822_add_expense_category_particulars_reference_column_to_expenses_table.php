<?php

use App\Enums\ExpenseCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExpenseCategoryParticularsReferenceColumnToExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('operating_expense');
            $table->string('expense_category')->after('user_id')->default(ExpenseCategory::MISCELLANEOUS_EXPENSE());
            $table->string('particulars')->after('expense_category');
            $table->string('reference')->after('particulars');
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
            $table->dropColumn('expense_category');
            $table->string('operating_expense');
            $table->dropColumn('particulars');
        });
    }
}
