<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnToEmployeeBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_benefits', function (Blueprint $table) {
            $table->dropColumn('amount');

            $table->decimal('employee_share_amount', 16,2)->after('employee_benefit_type_id')->nullable();
            $table->decimal('employer_share_amount', 16,2)->after('employee_share_amount')->nullable();
            $table->boolean('is_based_on_salary')->after('employer_share_amount')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_benefits', function (Blueprint $table) {
            $table->decimal('amount', 16,2);
            $table->dropColumn('employee_share_amount');
            $table->dropColumn('employer_share_amount');
            $table->dropColumn('is_based_on_salary');
        });
    }
}
