<?php

use App\Enums\TypeOfExpense;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->after('date_expense', function ($table) {
                $table->string('type_of_expense')->default(TypeOfExpense::GOODS());
                $table->decimal('withholding_tax', 16, 2)->default(0);
                $table->decimal('tax_amount', 16, 2)->default(0);
                $table->string('tin_number')->nullable();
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
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('type_of_expense');
            $table->dropColumn('withholding_tax');
            $table->dropColumn('tax_amount');
            $table->dropColumn('tin_number');
        });
    }
}
